<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Dashboard extends Model
{
    /**
     * Get total sales amount
     */
    public static function getTotalSales()
    {
        return DB::table('transaksis')->sum('total_bayar');
    }

    /**
     * Get total number of transactions
     */
    public static function getTotalTransactions()
    {
        return DB::table('transaksis')->count();
    }

    /**
     * Get total number of products
     */
    public static function getTotalProducts()
    {
        return DB::table('produks')->count();
    }

    /**
     * Get total number of customers
     */
    public static function getTotalCustomers()
    {
        return DB::table('pelanggans')->count();
    }

    /**
     * Get recent transactions
     */
    public static function getRecentTransactions($limit = 5)
    {
        return DB::table('transaksis')
            ->join('pelanggans', 'transaksis.id_pelanggan', '=', 'pelanggans.id_pelanggan')
            ->select('transaksis.*', 'pelanggans.nama as nama_pelanggan')
            ->orderBy('transaksis.tgl_transaksi', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * Get products with low stock (less than 10)
     */
    public static function getLowStockProducts($threshold = 10)
    {
        return DB::table('produks')
            ->where('stok', '<', $threshold)
            ->orderBy('stok', 'asc')
            ->get();
    }

    /**
     * Get sales data for the last 7 days
     */
    public static function getWeeklySales()
    {
        return DB::table('transaksis')
            ->select(DB::raw('DATE(tgl_transaksi) as date'), DB::raw('SUM(total_bayar) as total'))
            ->where('tgl_transaksi', '>=', now()->subDays(7))
            ->groupBy('date')
            ->orderBy('date', 'asc')
            ->get();
    }

    /**
     * Get top selling products
     */
    public static function getTopSellingProducts($limit = 5)
    {
        return DB::table('detail_penjualans')
            ->join('produks', 'detail_penjualans.id_produk', '=', 'produks.id_produk')
            ->select('produks.nama_produk', DB::raw('SUM(detail_penjualans.qty) as total_sold'))
            ->groupBy('detail_penjualans.id_produk', 'produks.nama_produk')
            ->orderBy('total_sold', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * Get dashboard statistics
     */
    public static function getDashboardStats()
    {
        return [
            'total_sales' => self::getTotalSales(),
            'total_transactions' => self::getTotalTransactions(),
            'total_products' => self::getTotalProducts(),
            'total_customers' => self::getTotalCustomers(),
            'recent_transactions' => self::getRecentTransactions(),
            'low_stock_products' => self::getLowStockProducts(),
            'weekly_sales' => self::getWeeklySales(),
            'top_selling_products' => self::getTopSellingProducts(),
        ];
    }
}
