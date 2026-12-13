<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use App\Models\AuditLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SettingsController extends Controller
{
    private const PAGES = [
        'store' => ['title'=>'Taarifa za Duka','description'=>'Utambulisho unaoonekana kwenye tovuti, risiti na mawasiliano.','fields'=>[
            'store_name'=>['Jina la duka','text'],'store_address'=>['Anwani','text'],'store_phone'=>['Simu / WhatsApp','text'],'store_email'=>['Barua pepe','email'],'store_hours'=>['Saa za kazi','text'],'store_tin'=>['TIN','text'],'store_vat_number'=>['Namba ya VAT','text'],'receipt_footer'=>['Ujumbe wa chini ya risiti','text'],
        ]],
        'sales' => ['title'=>'Mauzo na Malipo','description'=>'Mipaka ya punguzo, deni, kodi na mwonekano wa risiti.','fields'=>[
            'cashier_discount_limit'=>['Kikomo cha punguzo kwa Cashier (%)','number'],'customer_debt_limit'=>['Kikomo cha deni cha kawaida (TZS)','number'],'vat_rate'=>['VAT (%)','number'],'receipt_size'=>['Ukubwa wa risiti','select:80mm,A4'],'payment_methods'=>['Njia za malipo zilizowashwa','text'],
        ]],
        'stock' => ['title'=>'Stoo (Mipangilio)','description'=>'Viwango vya tahadhari na namna ya kuhesabu bidhaa.','fields'=>[
            'default_low_stock'=>['Kiwango cha tahadhari cha chaguo-msingi','number'],'stock_units'=>['Vipimo vinavyotumika','text'],'slow_moving_days'=>['Siku za bidhaa zisizouzika','number'],
        ]],
        'notifications' => ['title'=>'Notifications na SMS','description'=>'Weka provider ya SMS na usanidi wa ujumbe. API key huonyeshwa ikiwa imefichwa.','fields'=>[
            'sms_provider'=>['Mtoa huduma wa SMS','select:Beem,NextSMS'],'sms_api_key'=>['API key','password'],'sms_sender_name'=>['Jina la mtumaji','text'],'sms_payment_template'=>['Kiolezo cha malipo','text'],'sms_debt_template'=>['Kiolezo cha kumbusho la deni','text'],
        ]],
        'users' => ['title'=>'Watumiaji','description'=>'Akaunti za wafanyakazi husimamiwa hapa. Akaunti huzima bila kufutwa.','fields'=>[]],
        'roles' => ['title'=>'Majukumu na Ruhusa','description'=>'Matrix ya permissions ya roles. Ruhusa za Admin hazibadiliki kwa ukurasa huu.','fields'=>[]],
        'security' => ['title'=>'Backup na Usalama','description'=>'Muda wa session na usalama wa kuingia.','fields'=>[
            'session_timeout_minutes'=>['Muda wa session (dakika)','number'],'login_attempt_limit'=>['Majaribio ya login kwa dakika','number'],
        ]],
    ];

    public function show(string $section): View
    {
        abort_unless(isset(self::PAGES[$section]),404);
        $this->authorizeSection($section);
        $page=self::PAGES[$section];
        $values=Setting::whereIn('key',array_keys($page['fields']))->pluck('value','key');
        $apiKeyConfigured=$section==='notifications' && Setting::where('key','sms_api_key')->whereNotNull('value')->where('value','!=','')->exists();

        $editable=auth()->user()->can('settings.manage');
        return view('admin.settings.show',compact('section','page','values','editable','apiKeyConfigured'));
    }

    public function update(Request $request,string $section): RedirectResponse
    {
        abort_unless(isset(self::PAGES[$section]),404);
        $this->authorizeSection($section);
        $fields=self::PAGES[$section]['fields'];
        $rules=[];
        foreach($fields as $key=>[$label,$type]) {
            $rules[$key]=str_starts_with($type,'select:')
                ? ['nullable','string',Rule::in(explode(',',substr($type,7)))]
                : ($type==='number'?['nullable','numeric','min:0','max:100000000']:($type==='email'?['nullable','email','max:255']:['nullable','string','max:2000']));
        }
        $data=$request->validate($rules);
        $changes=[];
        foreach($data as $key=>$value) {
            if ($key==='sms_api_key' && $value==='') continue;
            $setting=Setting::firstOrNew(['key'=>$key]);
            $changes[$key]=$key==='sms_api_key'
                ? ['changed'=>true]
                : ['old'=>$setting->exists?$setting->value:null,'new'=>$value];
            if ($key==='sms_api_key') $value=Crypt::encryptString($value);
            Setting::updateOrCreate(['key'=>$key],['value'=>$value]);
            cache()->forget('store-setting.'.$key);
        }
        if ($changes) {
            AuditLog::create([
                'user_id'=>$request->user()->id,'action'=>'Amesasisha mipangilio',
                'model_type'=>Setting::class,'changes'=>$changes,'ip_address'=>$request->ip(),
            ]);
        }

        return back()->with('success','Mipangilio imehifadhiwa.');
    }

    private function authorizeSection(string $section): void
    {
        if ($section === 'stock' && auth()->user()->can('stock.view') && ! auth()->user()->can('settings.manage')) return;
        abort_unless(auth()->user()->can('settings.manage'),403);
    }
}
