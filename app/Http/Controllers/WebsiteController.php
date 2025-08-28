<?php

namespace App\Http\Controllers;

use App\Models\Coupon;
use App\Models\ZipCode;
use App\Models\ServiceType;
use App\Models\ServiceUnit;
use App\Models\AddOn;
use Illuminate\Http\Request;
use App\Models\ServiceTypeProfile;
use Illuminate\Support\Facades\DB;
use App\Models\CouponConfiguration;
use Illuminate\Support\Facades\Session;

class WebsiteController extends Controller
{
    public function showHome () {
        // dd(phpinfo());
        // $theZipCodes = ZipCode::all();
        // // dd($theZipCodes);
        // foreach ($theZipCodes as $indiv_zipCode) {
        //     $indiv_zipCode->is_serviceable = 'true';
        //     $indiv_zipCode->save();
        // }
        return view ('website.homepage');
    }
    public function validateZipCodeAjax (Request $request) {
        
        //  dd($request);
        
        $state = $request->state;
        $zipCode = $request->serviceAreaZipCode;
        
        $getAreaAndZipCode = ZipCode::where('is_serviceable', '=', 'true')->where('state', '=', $state)->where('zip_code', '=', $zipCode)->first();
        
        if ($getAreaAndZipCode === null) {
            // Return message as not found
            return response()->json(['success'=>'Zip Code Not Found']);
            
        }
        
        else {
            // Proceed to next stsep
            // return response()->json(['success'=> 'Area and Zip Code '.$state.'-'.$zipCode.' found.']);  
            return response()->json(['success'=> 'Area and Zip Code found']);           
        }
        
    }
    
    
    public function fetchServicePriceAjax (Request $request) {
        
        //  dd($request);
        
        $serviceType = $request->serviceType;
        $bedrooms = $request->numberOfBedrooms;
        $bathrooms = $request->numberOfBathrooms;
        
        $getServiceTypeProfile = ServiceTypeProfile::where('service_type_name', '=', $serviceType)->where('bedrooms', '=', $bedrooms)->where('bathrooms', '=', $bathrooms)->first();
        
        
        if ($getServiceTypeProfile === null) {
            // Return message as not found
            return response()->json(['success'=>'Service Type Profile Not Found']);
            
        }
        
        else {
            // Proceed to next step
            $serviceCost = $getServiceTypeProfile->service_cost;
            return response()->json(['success'=> $serviceCost, 'numberOfHours' => number_format($getServiceTypeProfile->hours, 1), 'numberOfProviders' => $getServiceTypeProfile->number_of_service_providers]);            
        }
        
    }
    
    public function validateCouponAjax (Request $request) {
        
        //  dd($request);
        
        $couponCode = $request->couponCode;
        $serviceArea = $request->serviceArea;
        $zipCode = $request->zipCode;
        
        $getCouponCode = Coupon::where(DB::raw('BINARY `coupon_code`'), $couponCode)->first();
        
        if ($getCouponCode === null) {
            // Return message as not found
            return response()->json(['success'=> 'Coupon not valid']);
            
        }
        
        else {
            // Proceed to next step
            $getCouponCodeConfiguration = CouponConfiguration::where('coupon_master_code', '=', $getCouponCode->coupon_master_code)->first();
            return response()->json(['success'=> 'Coupon valid', 'theCouponCode' => $getCouponCode, 'theCouponCodeConfiguration' => $getCouponCodeConfiguration]);            
        }
        
    }
    
    
    public function showBookServicePage (Request $request) {
        return redirect('/');
        
        $serviceTypes = ServiceType::where('is_enabled', '=', 'true')->get();
        $serviceTypeProfiles = ServiceTypeProfile::where('is_enabled', '=', 'true')->get();
        return view ('website.book_service', compact('serviceTypes', 'serviceTypeProfiles'));
    }
    
    
    public function proceedToBooking (Request $request) {
        
        //dd($request);
        
        $serviceArea = $request->serviceAreaSubmit;
        $zipCode = $request->zipCodeSubmit;
        $getAreaAndZipCode = ZipCode::where('state', '=', $serviceArea)->where('zip_code', '=', $zipCode)->first();
        
        if ($request->couponCodeSubmit !== null) {
            $couponCode = $request->couponCodeSubmit;
            $getCouponCode = Coupon::where(DB::raw('BINARY `coupon_code`'), $couponCode)->first();
            if ($getCouponCode === null && $getAreaAndZipCode === null) {
                abort(403);
            }
            $getCouponConfiguration = CouponConfiguration::where('coupon_master_code', '=', $getCouponCode->coupon_master_code)->first();
            if ($getCouponConfiguration === null) {
                abort(403);
            }
            $getCouponCodeBedrooms = $getCouponConfiguration->number_of_bedrooms_covered;
            $couponCodeMaxBedroom = (max(json_decode($getCouponCodeBedrooms)));
            // dd($couponCodeMaxBedroom);
        }
        
        if ($serviceArea == 'NY') {
            $serviceAreaName = 'New York';
        }
        if ($serviceArea == 'NJ') {
            $serviceAreaName = 'New Jersey';
        }
        if ($serviceArea == 'CT') {
            $serviceAreaName = 'Connecticut';
        }
        $serviceAreaCode = $serviceArea;
        $serviceTypes = ServiceType::where('is_enabled', '=', 'true')->get();
        $serviceTypeProfiles = ServiceTypeProfile::where('is_enabled', '=', 'true')->get();

        $addOns = AddOn::where('is_enabled', '=', 'true')->get();
        $sanitizeService = AddOn::find(6);
        
        
        if ($request->couponCodeSubmit !== null) {
            return view ('website.book_service', compact('serviceTypes', 'serviceTypeProfiles', 'couponCode', 'zipCode', 'getCouponCode', 'getCouponConfiguration', 'couponCodeMaxBedroom', 'serviceAreaName', 'serviceAreaCode', 'serviceArea', 'addOns', 'sanitizeService'));
        }
        else {
            return view ('website.book_service', compact('serviceTypes', 'serviceTypeProfiles', 'zipCode', 'serviceAreaName', 'serviceAreaCode', 'serviceArea', 'addOns', 'sanitizeService'));
        }
    }


    public function checkout (Request $request) {
        
        // dd($request);

        $getServiceProfile = ServiceTypeProfile::where('is_enabled', '=', 'true')->where('service_type_name', '=', $request->bookServiceType)->where('bedrooms', '=', $request->bookNumberOfBedrooms)->where('bathrooms', '=', $request->bookNumberOfBathrooms)->first();
        $specificCleaningType = $request->bookSpecificCleaningType;
        $sanitizeService = $request->bookSanitizeService;

        $zipCode = $request->zipCode;
        $serviceArea = $request->serviceArea;
        $couponCode = $request->bookCouponCode;
        $addOns = AddOn::whereIn('id', $request->addOns)->get();

        Session::put('sessionServiceProfile', $getServiceProfile);
        Session::put('sessionSpecificCleaningType', $specificCleaningType);
        Session::put('sessionSanitizeService', $sanitizeService);
        Session::put('sessionZipCode', $zipCode);
        Session::put('sessionServiceArea', $serviceArea);
        Session::put('sessionCouponCode', $couponCode);
        Session::put('sessionAddOns', $addOns);

        $theAddOnHours = 0;
        $theAddOnPriceTotal = 0;
        foreach ($addOns as $indiv_addOn) {
            $theAddOnHours = $theAddOnHours + $indiv_addOn->bedroom_1_hours;
            $theAddOnPriceTotal = $theAddOnPriceTotal + $indiv_addOn->bedroom_1_price;
        }

        if ($sanitizeService !== null) {
            $sanitizeServiceHours = AddOn::find(6)->bedroom_1_hours;
            $sanitizeServicePrice = AddOn::find(6)->bedroom_1_price;
            $currentLaborHours = $getServiceProfile->hours + $sanitizeServiceHours + $theAddOnHours;
            //dd($currentLaborHours);
            Session::put('sessionCurrentLaborHours', $currentLaborHours);
            Session::put('sessionSanitizeServicePrice', $sanitizeServicePrice);
        }

        $subtotal = ($getServiceProfile->service_cost + $theAddOnPriceTotal + $sanitizeServicePrice);
        $taxValue = number_format($subtotal * 0.12, 2);
        Session::put('taxValue', $taxValue);
        Session::put('subtotal', $subtotal);

        //dd(Session::all());

        $prcAddOns = AddOn::where('add_on_name', 'LIKE', '%Post Renovation Clean%')->get();

        return view ('website.checkout', compact('prcAddOns'));
    }

    public function checkoutPage2 (Request $request) {
        //dd($request);
        $getThePrcAddOn = AddOn::find($request->prcAddOn);
        //dd($getThePrcAddOn);
        $newSubtotal = Session::get('subtotal') + $getThePrcAddOn->bedroom_1_price;
        // dd($newSubtotal);
        Session::put('subtotal', $newSubtotal);
        $newTaxValue = number_format($newSubtotal * 0.12, 2);
        Session::put('taxValue', $newTaxValue);
        //Session::get('')
        Session::put('sessionPrcAddOn', $getThePrcAddOn);

        if ($request->isMovingClean == 'true') {
            Session::put('isMovingClean', 'true');
        }

        return view ('website.checkout_page2');
    }

    public function checkoutPage3 (Request $request) {
        // dd($request);
        return view ('website.checkout_page3');
    }
    

    public function showChosenPage ($page) {
        // dd($page);
        if ($page == 'about-us') {
            return view ('website.about_us');
        }

        if ($page == 'faq') {
            return view ('website.faq');
        }

        if ($page == 'reviews') {
            return view ('website.reviews');
        }

        if ($page == 'services') {
            return view ('website.services');
        }

        if ($page == 'labor-hours') {
            return view ('website.labor_hours');
        }

        if ($page == 'contact-us') {
            return view ('website.contact_us');
        }

        if ($page == 'covid19-sanitize-service') {
            return view ('website.covid19_sanitize_service');
        }

        if ($page == 'policies-terms-of-service') {
            return view ('website.policies_terms_of_service');
        }

        else {
            abort(404);
        }
    }
    

    
    
    
    // public function getNYZipCodes () {
    //     $json = file_get_contents('https://data.ny.gov/resource/juva-r6g2.json');
    //     dd(json_decode($json));
    
    //     $nyZipCodes = json_decode($json);
    
    //     foreach ($nyZipCodes as $indiv_nyZipCode) {
    //         $newZipCode  = new ZipCode;
    //         $newZipCode->area = 1;
    //         $newZipCode->county = $indiv_nyZipCode->county;
    //         $newZipCode->state_fips = $indiv_nyZipCode->state_fips;
    //         $newZipCode->county_code = $indiv_nyZipCode->county_code;
    //         $newZipCode->county_fips = $indiv_nyZipCode->county_fips;
    //         $newZipCode->zip_code = $indiv_nyZipCode->zip_code;
    //         $newZipCode->is_enabled = 'true';
    
    //         $newZipCode->save();
    //     }
    
    //     dd('Done');
    
    // }
    
}
