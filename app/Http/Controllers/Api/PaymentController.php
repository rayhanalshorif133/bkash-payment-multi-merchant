<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\ConsentCreate;
use Illuminate\Http\Request;
use App\Traits\BkashTrait;


class PaymentController extends Controller
{

    use BkashTrait;

    public function payment(Request $request)
    {
        try {

            $keyword =  $request->keyword;
            $msisdn =  $request->msisdn;

            
            if (!$keyword || !$msisdn) {
                return redirect()->back()->with('error', 'Invalid request parameters');
            }

            $consentCreate = new ConsentCreate();
            $consentCreate->keyword = $keyword;
            $consentCreate->msisdn = $msisdn;
            $consentCreate->redirect_url = $request->redirect_url;
            $consentCreate->amount = $request->amount;
            $consentCreate->hit_url = $request->fullUrl();
            $consentCreate->save();
            $service = Service::select()->where('keyword', $keyword)->first();
            $token = $this->getToken($service->mode);
            return $this->createPayment($token, $msisdn, $service, $consentCreate);
        } catch (\Throwable $th) {
            return redirect()->back();
        }
    }
}
