<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DemoController extends Controller
{
    private const TEST_ACCOUNTS = [
        ['institution' => 'Zamtel', 'product_id' => 1665, 'nfs_reference' => '0750216868', 'expected_first_name' => 'aaa',       'expected_last_name' => 'killian'],
        ['institution' => 'Airtel', 'product_id' => 1642, 'nfs_reference' => '0971234567', 'expected_first_name' => 'TestFirst', 'expected_last_name' => 'TestLast'],
        ['institution' => 'MTN',    'product_id' => 1645, 'nfs_reference' => '0965000001', 'expected_first_name' => 'Test',      'expected_last_name' => 'User'],
        ['institution' => 'Zoona',  'product_id' => 1676, 'nfs_reference' => null,         'expected_first_name' => null,        'expected_last_name' => null],
    ];

    private const CLEARABLE = ['0750216868', '0971234567', '0965000001'];

    public function nfsStatus()
    {
        $statuses = [];
        foreach (self::TEST_ACCOUNTS as $acct) {
            $inUse = false;
            if ($acct['nfs_reference']) {
                $inUse = \App\Models\Customer::where('nfs_reference', $acct['nfs_reference'])->exists();
            }
            $statuses[] = array_merge($acct, ['in_use' => $inUse]);
        }
        return response()->json($statuses);
    }

    public function clearRecord(Request $request)
    {
        $ref = $request->input('nfs_reference');

        if (!in_array($ref, self::CLEARABLE)) {
            return response()->json(['success' => false, 'message' => 'Not a clearable test account.'], 403);
        }

        $customer = \App\Models\Customer::where('nfs_reference', $ref)->first();
        if (!$customer) {
            return response()->json(['success' => true, 'message' => 'Already clear.']);
        }

        $userId = $customer->user_id;

        DB::statement('DELETE wb FROM wallet_balances wb JOIN wallets w ON wb.wallet_id=w.id WHERE w.customer_id=?', [$customer->id]);
        DB::table('wallets')->where('customer_id', $customer->id)->delete();
        DB::statement('DELETE kd FROM kyc_documents kd JOIN kyc_cases kc ON kd.kyc_id=kc.id WHERE kc.customer_id=?', [$customer->id]);
        DB::table('kyc_cases')->where('customer_id', $customer->id)->delete();
        DB::table('customers')->where('id', $customer->id)->delete();
        if ($userId) {
            DB::table('users')->where('id', $userId)->delete();
        }

        session()->forget(['signup_draft', 'otp_pending']);

        return response()->json(['success' => true, 'message' => 'Cleared.']);
    }
}
