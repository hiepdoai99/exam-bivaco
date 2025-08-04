<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Order;
use App\Models\Distributor;
use App\Models\Bonus;
use Carbon\Carbon;
use DB;

class ShareBonus extends Command
{
    protected $signature = 'bonus:share {month?}';
    protected $description = 'Tính thưởng đồng chia 1% theo tháng';

    public function handle()
    {
        $month = $this->argument('month')
            ? Carbon::parse($this->argument('month'))->startOfMonth()
            : now()->startOfMonth();

        $this->info("Tính thưởng tháng: " . $month->format('Y-m'));

        // 1. Tổng doanh số hệ thống tháng này
        $totalSales = Order::whereMonth('created_at', $month->month)
            ->whereYear('created_at', $month->year)
            ->sum('amount');

        $bonusPool = $totalSales * 0.01;

        $this->info("Tổng doanh số: $totalSales - Quỹ thưởng 1%: $bonusPool");

        $qualifiedDistributors = [];

        $distributors = Distributor::with('orders', 'branches.orders')->get();

        foreach ($distributors as $distributor) {
            // Check 3 tháng liên tiếp gần nhất bao gồm tháng hiện tại
            $isQualified = $this->checkDistributorQualification($distributor, $month);

            if ($isQualified) {
                $qualifiedDistributors[] = $distributor->id;
            }
        }

        $countQualified = count($qualifiedDistributors);
        if ($countQualified == 0) {
            $this->warn("Không có NPP nào đủ điều kiện trong tháng này.");
            return;
        }

        $bonusPerDistributor = $bonusPool / $countQualified;

        foreach ($qualifiedDistributors as $distributorId) {
            // Lưu vào bảng bonuses
            \App\Models\Bonus::create([
                'distributor_id' => $distributorId,
                'month' => $month->format('Y-m'),
                'bonus_amount' => $bonusPerDistributor,
            ]);

            $this->info("✅ NPP #$distributorId được thưởng: " . number_format($bonusPerDistributor) . " VND");
        }


        $this->info("Tổng số NPP đủ điều kiện: $countQualified");
    }

    private function checkDistributorQualification($distributor, $month)
    {
        // Kiểm tra 3 tháng liên tiếp trước đó (gồm tháng này)
        $period = collect();
        for ($i = 0; $i < 3; $i++) {
            $targetMonth = (clone $month)->subMonths($i);
            $period->push($targetMonth);
        }

        // Doanh số cá nhân ≥ 5 triệu mỗi tháng
        foreach ($period as $m) {
            $personalSales = $distributor->orders()
                ->whereMonth('created_at', $m->month)
                ->whereYear('created_at', $m->year)
                ->sum('amount');

            if ($personalSales < 5_000_000) return false;
        }

        // Có ≥ 2 nhánh đạt chuẩn
        $branchesQualified = 0;
        foreach ($distributor->branches as $branch) {
            $isBranchQualified = true;

            foreach ($period as $m) {
                $branchSales = $branch->orders()
                    ->whereMonth('created_at', $m->month)
                    ->whereYear('created_at', $m->year)
                    ->sum('amount');

                if ($branchSales < 250_000_000) {
                    $isBranchQualified = false;
                    break;
                }
            }

            if ($isBranchQualified) $branchesQualified++;
        }

        if ($branchesQualified < 2) return false;

        // Tháng hiện tại phải có doanh số cá nhân ≥ 5 triệu
        $currentMonthSales = $distributor->orders()
            ->whereMonth('created_at', $month->month)
            ->whereYear('created_at', $month->year)
            ->sum('amount');

        if ($currentMonthSales < 5_000_000) return false;

        return true;
    }
}
