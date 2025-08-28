<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AddOn;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AdminController extends Controller
{
    public function seedAddOns()
    {
        $now = Carbon::now();

        $addOns = [
            // name, hours (1-6), prices (1-6)
            ['Clean Inside Standard Size Oven', [0.5, 0.5, 0.5, 0.5, 0.5, 0.5], [40, 40, 40, 40, 40, 40]],
            ['Clean Inside Very Dirty or Large Oven', [1, 1, 1, 1, 1, 1], [60, 60, 60, 60, 60, 60]],
            ['Clean Inside Standard Size Refrigerator', [0.5, 0.5, 0.5, 0.5, 0.5, 0.5], [40, 40, 40, 40, 40, 40]],
            ['Clean Inside Large Size Refrigerator', [1, 1, 1, 1, 1, 1], [60, 60, 60, 60, 60, 60]],
            ['Regular Clean Finished Basement', [0.5, 0.5, 0.5, 0.75, 1, 1], [36, 45, 54, 63, 72, 81]],
            ['Deep Clean Finished Basement', [0.75, 0.75, 0.75, 1, 1.25, 1.5], [45, 63, 84, 108, 132, 150]],
            ['Clean Interior Windows', [0.5, 0.5, 1, 1.5, 2, 2.5], [50, 60, 85, 125, 150, 200]],
            ['Clean Inside Kitchen Cabinets', [0.5, 0.5, 0.5, 1.5, 1.5, 1.5], [40, 50, 75, 100, 125, 150]],
            ['Laundry Wash & Fold', [0.5, 0.5, 0.5, 0.5, 0.5, 0.5], [45, 45, 45, 45, 45, 45]],
            ['Clean Dishes / Load D/W', [0.5, 0.5, 0.5, 0.5, 0.5, 0.5], [30, 30, 30, 30, 30, 30]],
            ['Sweep Garage Floor Single-Door 8-9\' Wide', [0.5, 0.5, 0.5, 0.5, 0.5, 0.5], [35, 35, 35, 35, 35, 35]],
            ['Sweep Garage Floor Single-Door 16\' Wide / Double-Door', [1, 1, 1, 1, 1, 1], [60, 60, 60, 60, 60, 60]],
            ['Steam Mop Floors', [0.5, 0.5, 0.5, 0.5, 0.5, 0.5], [35, 35, 35, 35, 35, 35]],
            ['Vacuum and Wet Wipe Baseboards', [0.5, 1, 1.5, 2, 2.5, 3], [40, 60, 90, 120, 150, 180]],
            ['Same Day Service', [0, 0, 0, 0, 0, 0], [30, 30, 30, 30, 30, 30]],
            ['Clean Inside Standard Size Oven, Clean Inside Standard Size Refrigerator, Clean Inside Kitchen Cabinets', [1.5, 1.5, 2, 2.5, 2.5, 2.5], [120, 130, 150, 180, 180, 180]],
            ['Clean Inside Standard Size Oven, Clean Inside Standard Size Refrigerator, Clean Interior Windows', [1.5, 1.5, 2, 2.5, 3, 3.5], [120, 130, 155, 180, 205, 230]],
            ['Deep Clean Inside Standard Size Oven', [0.75, 0.75, 0.75, 0.75, 0.75, 0.75], [50, 50, 50, 50, 50, 50]],
            ['Deep Clean Inside Standard Size Refrigerator', [0.75, 0.75, 0.75, 0.75, 0.75, 0.75], [50, 50, 50, 50, 50, 50]],
            ['Empty Kitchen Cabinets', [0.25, 0.25, 0.25, 0.25, 0.25, 0.25], [25, 25, 25, 25, 25, 25]],
            ['Clean Inside Kitchen Cabinets, Deep Clean Inside Standard Size Oven, Deep Clean Inside Standard Size Refrigerator', [2, 2, 2.5, 3, 3, 3], [140, 150, 175, 200, 225, 250]],
        ];

        foreach ($addOns as $addOn) {
            DB::table('add_ons')->insert([
                'add_on_name' => $addOn[0],
                'bedroom_1_hours' => $addOn[1][0],
                'bedroom_2_hours' => $addOn[1][1],
                'bedroom_3_hours' => $addOn[1][2],
                'bedroom_4_hours' => $addOn[1][3],
                'bedroom_5_hours' => $addOn[1][4],
                'bedroom_6_hours' => $addOn[1][5],
                'bedroom_1_price' => $addOn[2][0],
                'bedroom_2_price' => $addOn[2][1],
                'bedroom_3_price' => $addOn[2][2],
                'bedroom_4_price' => $addOn[2][3],
                'bedroom_5_price' => $addOn[2][4],
                'bedroom_6_price' => $addOn[2][5],
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        return "Add-ons seeded successfully.";
    }
}
