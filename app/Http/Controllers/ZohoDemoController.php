<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use ZohoCrmSDK\Api\ZohoCrmApi;
use App\ModelsZoho\AccountZoho;
use App\ModelsZoho\ContactZoho;
use App\ModelsZoho\PotentialZoho;
use App\Models\Account;
use App\Models\Contact;
use App\Models\Potential;
use App\Models\StageHistoryPotential;

class ZohoDemoController extends Controller
{
    /**
     * Display the demo dashboard page.
     */
    public function index()
    {
        // Fetch a few local records to populate selectors in the forms
        $localAccounts = Account::orderBy('created_at', 'desc')->take(10)->get();
        $localDeals = Potential::orderBy('created_at', 'desc')->take(10)->get();
        $localContacts = Contact::orderBy('created_at', 'desc')->take(10)->get();

        return view('zoho.demo', compact('localAccounts', 'localDeals', 'localContacts'));
    }

    /**
     * Execute a specific task using selected mode (native vs model).
     */
    public function execute(Request $request)
    {
        $action = $request->input('action');
        $mode = $request->input('mode', 'model'); // 'native' or 'model'
        $params = $request->all();

        $startTime = microtime(true);
        $dbStatus = 'No database operations in native mode';
        $data = null;
        $error = null;

        try {
            switch ($action) {
                case 'create_account':
                    $name = $request->input('account_name', 'Default Account');
                    $phone = $request->input('account_phone', '0000000');
                    $website = $request->input('account_website', 'https://example.com');

                    if ($mode === 'native') {
                        $api = ZohoCrmApi::getInstance();
                        $data = $api->setModule('Accounts')->records()->insertRecords([
                            [
                                'Account_Name' => $name,
                                'Phone' => $phone,
                                'Website' => $website,
                            ]
                        ])->request();
                    } else {
                        $model = AccountZoho::createInZoho([
                            'account_name' => $name,
                            'phone' => $phone,
                            'website' => $website,
                        ]);
                        $model->saveToDB();
                        $dbStatus = 'Successfully saved and synchronized to local SQLite [accounts] table!';
                        $data = $model->getAllAttributes();
                    }
                    break;

                case 'create_deal':
                    $name = $request->input('deal_name', 'Default Deal');
                    $amount = (double) $request->input('deal_amount', 1000);
                    $stage = $request->input('deal_stage', 'Qualification');

                    if ($mode === 'native') {
                        $api = ZohoCrmApi::getInstance();
                        $data = $api->setModule('Potentials')->records()->insertRecords([
                            [
                                'Deal_Name' => $name,
                                'Amount' => $amount,
                                'Stage' => $stage,
                                'Closing_Date' => date('Y-m-d', strtotime('+30 days')),
                            ]
                        ])->request();
                    } else {
                        $model = PotentialZoho::createInZoho([
                            'deal_name' => $name,
                            'amount' => $amount,
                            'stage' => $stage,
                            'closing_date' => date('Y-m-d', strtotime('+30 days')),
                        ]);
                        $model->saveToDB();
                        $dbStatus = 'Successfully saved and synchronized to local SQLite [potentials] table!';
                        $data = $model->getAllAttributes();
                    }
                    break;

                case 'search_contact':
                    $email = $request->input('contact_email');
                    if (empty($email)) {
                        throw new \Exception('Email parameter is required for search.');
                    }

                    if ($mode === 'native') {
                        $api = ZohoCrmApi::getInstance();
                        $data = $api->setModule('Contacts')->records()->searchRecords()->where('Email', $email)->request();
                    } else {
                        $contacts = ContactZoho::allWhere()->where('email', $email)->get();
                        $data = [];
                        if ($contacts) {
                            foreach ($contacts as $contact) {
                                $contact->saveToDB(); // Sync found contacts locally
                                $data[] = $contact->getAllAttributes();
                            }
                            $dbStatus = 'Successfully synchronized found records to SQLite [contacts] table!';
                        } else {
                            $dbStatus = 'No records found to sync.';
                        }
                    }
                    break;

                case 'get_relations':
                    $accountId = $request->input('account_id');
                    if (empty($accountId)) {
                        throw new \Exception('Account ID is required to fetch related contacts.');
                    }

                    if ($mode === 'native') {
                        $api = ZohoCrmApi::getInstance();
                        $data = $api->setModule('Accounts')->records()->getRelatedRecords($accountId, 'Contacts')->request();
                    } else {
                        $account = AccountZoho::find($accountId);
                        if (!$account) {
                            throw new \Exception('Account not found in Zoho CRM.');
                        }
                        $contacts = $account->contacts; // calls relatedContacts relationship hasList under the hood
                        $data = [];
                        if ($contacts) {
                            foreach ($contacts as $contact) {
                                $contact->saveToDB();
                                $data[] = $contact->getAllAttributes();
                            }
                            $dbStatus = 'Successfully resolved relationship list and synced to SQLite!';
                        } else {
                            $dbStatus = 'No related contacts found.';
                        }
                    }
                    break;

                case 'view_subform':
                    $dealId = $request->input('deal_id');
                    if (empty($dealId)) {
                        throw new \Exception('Deal ID is required to fetch subforms.');
                    }

                    if ($mode === 'native') {
                        $api = ZohoCrmApi::getInstance();
                        $data = $api->setModule('Potentials')->records()->getRelatedRecords($dealId, 'Stage_History')->request();
                    } else {
                        $deal = PotentialZoho::find($dealId);
                        if (!$deal) {
                            throw new \Exception('Deal not found in Zoho CRM.');
                        }

                        // Fetch Stage_History via related list API
                        $api = ZohoCrmApi::getInstance();
                        $subformRows = $api->setModule('Potentials')->records()->getRelatedRecords($dealId, 'Stage_History')->request();
                        
                        $subformRowsMap = [];
                        if (!empty($subformRows)) {
                            foreach ($subformRows as $row) {
                                $rowId = $row['id'];
                                $subformRowsMap[$rowId] = [
                                    'duration_days' => $row['$duration_days'] ?? null,
                                    'probability' => $row['probability'] ?? null,
                                    'expected_revenue' => $row['Expected_Revenue'] ?? null,
                                    'amount' => $row['Amount'] ?? null,
                                    'last_modified_time' => isset($row['Last_Modified_Time']) ? date('Y-m-d H:i:s', strtotime($row['Last_Modified_Time'])) : null,
                                    'stage_id' => $row['Stage'] ?? null,
                                    'close_date' => isset($row['Close_Date']) ? date('Y-m-d', strtotime($row['Close_Date'])) : null,
                                ];
                            }
                        }
                        
                        $deal->setRowsSubform('Stage_History', $subformRowsMap);
                        $deal->saveToDB(); // Automatically writes Stage_History system subform to SQLite!
                        
                        $localRows = StageHistoryPotential::where('parent_module_id', $dealId)->get();
                        $data = [
                            'deal' => $deal->getAllAttributes(),
                            'stage_history_rows' => $localRows->toArray()
                        ];
                        $dbStatus = 'Fetched and successfully populated system subform [Stage_History] into SQLite [stage_history_potential] table!';
                    }
                    break;

                case 'coql_query':
                    $searchName = $request->input('search_name', '');

                    if ($mode === 'native') {
                        $api = ZohoCrmApi::getInstance();
                        $data = $api->setModule('Accounts')
                            ->records()
                            ->queryCOQL()
                            ->select('Accounts', ['id', 'Account_Name', 'Phone', 'Website'])
                            ->where('Account_Name', '=', $searchName)
                            ->request();
                    } else {
                        $results = AccountZoho::query()
                            ->columns(['id', 'account_name', 'phone', 'website'])
                            ->where('account_name', '=', $searchName)
                            ->get();
                        
                        $data = [];
                        if ($results) {
                            foreach ($results as $account) {
                                $data[] = $account->getAllAttributes();
                            }
                            $dbStatus = 'Executed COQL via Model Builder successfully!';
                        }
                    }
                    break;

                case 'bulk_collections':
                    $collection = AccountZoho::collection();
                    for ($i = 1; $i <= 5; $i++) {
                        $collection->put([
                            'account_name' => "Bulk Test Account $i (" . uniqid() . ")",
                            'phone' => "999123$i",
                            'website' => "https://bulk-demo-$i.com",
                        ]);
                    }

                    // Bulk insert (automatically chunked up to 100 items per call)
                    $collection->createInZoho();
                    // Sync bulk items to SQLite DB
                    $collection->saveToDB();

                    $data = [];
                    foreach ($collection->all() as $item) {
                        $data[] = $item->getAllAttributes();
                    }
                    $dbStatus = 'Created 5 accounts in 1 API request. Saved and synced all 5 records to local SQLite [accounts] table!';
                    break;

                default:
                    throw new \Exception('Unknown action request.');
            }
        } catch (\Exception $e) {
            $error = $e->getMessage();
        }

        $duration = round((microtime(true) - $startTime) * 1000, 2);

        return response()->json([
            'success' => is_null($error),
            'mode' => $mode,
            'duration' => $duration . ' ms',
            'db_status' => $dbStatus,
            'data' => $data,
            'error' => $error
        ]);
    }
}
