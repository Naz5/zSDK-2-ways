<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Zoho CRM Demo Dashboard</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            background-color: #f8f9fa;
            color: #333;
            margin: 0;
            padding: 0;
        }
        .header {
            background-color: #ffffff;
            border-bottom: 1px solid #dee2e6;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
            color: #0d6efd;
        }
        .status-badge {
            background-color: #d1e7dd;
            color: #0f5132;
            padding: 6px 12px;
            border-radius: 4px;
            font-size: 14px;
            font-weight: bold;
            border: 1px solid #badbcc;
        }
        .container {
            display: flex;
            min-height: calc(100vh - 70px);
        }
        .sidebar {
            width: 250px;
            background-color: #ffffff;
            border-right: 1px solid #dee2e6;
            padding: 20px 0;
        }
        .sidebar-menu {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        .sidebar-item {
            padding: 12px 25px;
            cursor: pointer;
            border-left: 4px solid transparent;
            font-weight: 500;
        }
        .sidebar-item:hover {
            background-color: #f1f3f5;
        }
        .sidebar-item.active {
            background-color: #e8f0fe;
            color: #0d6efd;
            border-left-color: #0d6efd;
        }
        .content {
            flex: 1;
            padding: 30px;
        }
        .card {
            background-color: #ffffff;
            border: 1px solid #dee2e6;
            border-radius: 6px;
            padding: 25px;
            margin-bottom: 25px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.02);
        }
        .card-title {
            margin-top: 0;
            margin-bottom: 20px;
            font-size: 18px;
            border-bottom: 1px solid #eee;
            padding-bottom: 10px;
        }
        .form-group {
            margin-bottom: 15px;
        }
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            font-size: 14px;
        }
        .form-control {
            width: 100%;
            max-width: 400px;
            padding: 8px 12px;
            border: 1px solid #ccc;
            border-radius: 4px;
            font-size: 14px;
            box-sizing: border-box;
        }
        .form-control:focus {
            border-color: #86b7fe;
            outline: 0;
            box-shadow: 0 0 0 0.25rem rgba(13,110,253,0.25);
        }
        .btn {
            background-color: #0d6efd;
            color: #ffffff;
            border: 1px solid #0d6efd;
            padding: 8px 16px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 500;
            transition: background-color 0.15s;
        }
        .btn:hover {
            background-color: #0b5ed7;
            border-color: #0a58ca;
        }
        .btn-success {
            background-color: #198754;
            border-color: #198754;
        }
        .btn-success:hover {
            background-color: #157347;
            border-color: #146c43;
        }
        .engine-select {
            margin-bottom: 20px;
            padding: 10px;
            background-color: #e9ecef;
            border-radius: 4px;
            display: inline-block;
        }
        .engine-select label {
            margin-right: 15px;
            font-weight: bold;
            cursor: pointer;
        }
        .result-panel {
            margin-top: 25px;
            border: 1px solid #dee2e6;
            border-radius: 4px;
            background-color: #f8f9fa;
            padding: 20px;
            display: none;
        }
        .result-panel.active {
            display: block;
        }
        .badge {
            display: inline-block;
            padding: 3px 6px;
            font-size: 12px;
            font-weight: bold;
            border-radius: 4px;
        }
        .badge-info {
            background-color: #cff4fc;
            color: #055160;
            border: 1px solid #b6effb;
        }
        .badge-success {
            background-color: #d1e7dd;
            color: #0f5132;
            border: 1px solid #badbcc;
        }
        .table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
            font-size: 14px;
        }
        .table th, .table td {
            border: 1px solid #dee2e6;
            padding: 10px;
            text-align: left;
        }
        .table th {
            background-color: #e9ecef;
            font-weight: bold;
        }
        .loader {
            display: none;
            border: 4px solid #f3f3f3;
            border-top: 4px solid #0d6efd;
            border-radius: 50%;
            width: 30px;
            height: 30px;
            animation: spin 1s linear infinite;
            margin: 15px auto;
        }
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        .toast-message {
            min-width: 300px;
            margin-bottom: 10px;
            padding: 15px;
            border-radius: 4px;
            color: #fff;
            font-size: 14px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            animation: slideIn 0.3s ease-out;
            opacity: 1;
            transition: opacity 0.4s ease-out;
        }
        @keyframes slideIn {
            from { transform: translateX(120%); }
            to { transform: translateX(0); }
        }
    </style>
</head>
<body>

    <div class="header">
        <h1>Zoho CRM SDK</h1>
    </div>

    <div class="container">
        <div class="sidebar">
            <ul class="sidebar-menu">
                <li class="sidebar-item active" onclick="switchTab('tab-create')">1. Create Record</li>
                <li class="sidebar-item" onclick="switchTab('tab-search')">2. Search Contacts</li>
                <li class="sidebar-item" onclick="switchTab('tab-relations')">3. Get Related Records</li>
                <li class="sidebar-item" onclick="switchTab('tab-subforms')">4. Subforms</li>
                <li class="sidebar-item" onclick="switchTab('tab-coql')">5. COQL Filters</li>
                <li class="sidebar-item" onclick="switchTab('tab-collections')">6. Bulk Collections</li>
            </ul>
        </div>

        <div class="content">
            <!-- ENGINE SELECTION -->
            <div class="engine-select">
                <span style="margin-right: 15px; font-weight: bold;">Execution Engine:</span>
                <label>
                    <input type="radio" name="execution_mode" value="model" checked> Zoho Models
                </label>
                <label style="margin-left: 20px;">
                    <input type="radio" name="execution_mode" value="native"> Native API
                </label>
            </div>

            <!-- LOADER -->
            <div id="loader" class="loader"></div>

            <!-- TAB 1: CREATE RECORD -->
            <div id="tab-create" class="tab-content">
                <div class="card">
                    <h3 class="card-title">Create New Account</h3>
                    <form id="form-create-account" onsubmit="handleFormSubmit(event, 'create_account')">
                        <div class="form-group">
                            <label>Account Name</label>
                            <input type="text" name="account_name" class="form-control" placeholder="e.g. Acme Corp" required>
                        </div>
                        <div class="form-group">
                            <label>Phone Number</label>
                            <input type="text" name="account_phone" class="form-control" placeholder="e.g. +1 555-0199">
                        </div>
                        <div class="form-group">
                            <label>Website</label>
                            <input type="url" name="account_website" class="form-control" placeholder="e.g. https://acme.com">
                        </div>
                        <button type="submit" class="btn">Create Account</button>
                    </form>
                </div>

                <div class="card">
                    <h3 class="card-title">Create New Deal</h3>
                    <form id="form-create-deal" onsubmit="handleFormSubmit(event, 'create_deal')">
                        <div class="form-group">
                            <label>Deal Name</label>
                            <input type="text" name="deal_name" class="form-control" placeholder="e.g. Q3 Software License" required>
                        </div>
                        <div class="form-group">
                            <label>Amount ($)</label>
                            <input type="number" name="deal_amount" class="form-control" placeholder="e.g. 5000" value="5000">
                        </div>
                        <div class="form-group">
                            <label>Deal Stage</label>
                            <select name="deal_stage" class="form-control">
                                <option value="Qualification">Qualification</option>
                                <option value="Needs Analysis">Needs Analysis</option>
                                <option value="Proposal/Price Quote">Proposal/Price Quote</option>
                                <option value="Closed Won">Closed Won</option>
                            </select>
                        </div>
                        <button type="submit" class="btn">Create Deal</button>
                    </form>
                </div>
            </div>

            <!-- TAB 2: SEARCH CONTACTS -->
            <div id="tab-search" class="tab-content" style="display: none;">
                <div class="card">
                    <h3 class="card-title">Search Contacts by Email</h3>
                    <form id="form-search-contact" onsubmit="handleFormSubmit(event, 'search_contact')">
                        <div class="form-group">
                            <label>Email Address</label>
                            <input type="email" name="contact_email" class="form-control" placeholder="e.g. test@gmail.com" required>
                        </div>
                        <button type="submit" class="btn">Search</button>
                    </form>
                    <div id="search-result" style="margin-top: 25px;"></div>
                </div>
            </div>

            <!-- TAB 3: GET RELATED RECORDS -->
            <div id="tab-relations" class="tab-content" style="display: none;">
                <div class="card">
                    <h3 class="card-title">Get Related Contacts for Account</h3>
                    <form id="form-get-relations" onsubmit="handleFormSubmit(event, 'get_relations')">
                        <div class="form-group">
                            <label>Select Account</label>
                            <select name="account_id" class="form-control" required style="max-width: 500px;">
                                <option value="">-- Select Account --</option>
                                @foreach($localAccounts as $account)
                                    <option value="{{ $account->id }}">{{ $account->account_name }} (ID: {{ $account->id }})</option>
                                @endforeach
                            </select>
                            <small style="display: block; margin-top: 5px; color: #666;">
                                List populated from local SQLite sync.
                            </small>
                        </div>
                        <button type="submit" class="btn">Load Related Contacts</button>
                    </form>
                    <div id="relations-result" style="margin-top: 25px;"></div>
                </div>
            </div>

            <!-- TAB 4: SUBFORMS -->
            <div id="tab-subforms" class="tab-content" style="display: none;">
                <div class="card">
                    <h3 class="card-title">View Deal Stage History (System Subform)</h3>
                    <form id="form-view-subform" onsubmit="handleFormSubmit(event, 'view_subform')">
                        <div class="form-group">
                            <label>Select Deal</label>
                            <select name="deal_id" class="form-control" required style="max-width: 500px;">
                                <option value="">-- Select Deal --</option>
                                @foreach($localDeals as $deal)
                                    <option value="{{ $deal->id }}">{{ $deal->deal_name }} (ID: {{ $deal->id }})</option>
                                @endforeach
                            </select>
                        </div>
                        <button type="submit" class="btn">Fetch Stage History Subform</button>
                    </form>
                    <div id="subforms-result" style="margin-top: 25px;"></div>
                </div>
            </div>

            <!-- TAB 5: COQL FILTERS -->
            <div id="tab-coql" class="tab-content" style="display: none;">
                <div class="card">
                    <h3 class="card-title">Filter Accounts using COQL</h3>
                    <form id="form-coql" onsubmit="handleFormSubmit(event, 'coql_query')">
                        <div class="form-group">
                            <label>Search Account Name Exactly</label>
                            <input type="text" name="search_name" class="form-control" placeholder="e.g. Test" required>
                        </div>
                        <button type="submit" class="btn">Execute COQL Query</button>
                    </form>
                    <div id="coql-result" style="margin-top: 25px;"></div>
                </div>
            </div>

            <!-- TAB 6: BULK COLLECTIONS -->
            <div id="tab-collections" class="tab-content" style="display: none;">
                <div class="card">
                    <h3 class="card-title">Bulk Import Accounts (Collections)</h3>
                    <button class="btn btn-success" onclick="triggerCollectionsBulk()">Run Bulk Collection Import</button>
                    <div id="collections-result" style="margin-top: 25px;"></div>
                </div>
            </div>

        </div>
    </div>

    <!-- TOAST CONTAINER -->
    <div id="toast-container" style="position: fixed; top: 20px; right: 20px; z-index: 9999;"></div>

    <script>
        function switchTab(tabId) {
            // Hide all tab content
            document.querySelectorAll('.tab-content').forEach(tab => {
                tab.style.display = 'none';
            });
            // Remove active class from menu items
            document.querySelectorAll('.sidebar-item').forEach(item => {
                item.classList.remove('active');
            });
            // Show selected tab content
            document.getElementById(tabId).style.display = 'block';
            // Set current menu item active
            if (event && event.currentTarget) {
                event.currentTarget.classList.add('active');
            }

            // Hide Native API option on bulk collections
            const nativeRadio = document.querySelector('input[name="execution_mode"][value="native"]');
            if (nativeRadio) {
                const nativeLabel = nativeRadio.parentNode;
                if (tabId === 'tab-collections') {
                    // Default to model selection and hide native option
                    document.querySelector('input[name="execution_mode"][value="model"]').checked = true;
                    nativeLabel.style.display = 'none';
                } else {
                    nativeLabel.style.display = 'inline-block';
                }
            }
        }

        function showToast(message, type = 'info') {
            const container = document.getElementById('toast-container');
            const toast = document.createElement('div');
            toast.className = 'toast-message';
            
            if (type === 'success') {
                toast.style.backgroundColor = '#198754';
            } else if (type === 'error') {
                toast.style.backgroundColor = '#dc3545';
            } else { // info / warning
                toast.style.backgroundColor = '#0dcaf0';
                toast.style.color = '#333';
                toast.style.fontWeight = '500';
            }
            
            toast.innerText = message;
            container.appendChild(toast);
            
            setTimeout(() => {
                toast.style.opacity = '0';
                setTimeout(() => toast.remove(), 400);
            }, 5000);
        }

        function handleFormSubmit(event, action) {
            event.preventDefault();
            const form = event.target;
            const formData = new FormData(form);
            const executionMode = document.querySelector('input[name="execution_mode"]:checked').value;
            
            formData.append('action', action);
            formData.append('mode', executionMode);

            runAjax(formData);
        }

        function triggerCollectionsBulk() {
            const formData = new FormData();
            formData.append('action', 'bulk_collections');
            formData.append('mode', 'model'); // Collections only supported in Model mode
            runAjax(formData);
        }

        function runAjax(formData) {
            const loader = document.getElementById('loader');
            const action = formData.get('action');
            
            // Determine result container for actions that list data
            let resultContainer = null;
            if (action === 'search_contact') {
                resultContainer = document.getElementById('search-result');
            } else if (action === 'get_relations') {
                resultContainer = document.getElementById('relations-result');
            } else if (action === 'view_subform') {
                resultContainer = document.getElementById('subforms-result');
            } else if (action === 'coql_query') {
                resultContainer = document.getElementById('coql-result');
            } else if (action === 'bulk_collections') {
                resultContainer = document.getElementById('collections-result');
            }

            if (resultContainer) {
                resultContainer.innerHTML = '';
            }
            
            loader.style.display = 'block';

            fetch('/zoho-demo/execute', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: formData
            })
            .then(response => response.json())
            .then(res => {
                loader.style.display = 'none';

                if (!res.success) {
                    const errorMsg = "Execution Error: " + (res.error || "Unknown error occurred.");
                    showToast(errorMsg, "error");
                    if (resultContainer) {
                        resultContainer.innerHTML = `<div style="color: #842029; background-color: #f8d7da; border: 1px solid #f5c2c7; padding: 15px; border-radius: 4px;">${errorMsg}</div>`;
                    }
                    return;
                }

                // Handling record creation
                if (action === 'create_account' || action === 'create_deal') {
                    const engineLabel = res.mode === 'native' ? ' (Native API)' : ' (Zoho Model)';
                    if (action === 'create_account') {
                        showToast("Account successfully created!" + engineLabel, "success");
                        document.getElementById('form-create-account').reset();
                    } else if (action === 'create_deal') {
                        showToast("Deal successfully created!" + engineLabel, "success");
                        document.getElementById('form-create-deal').reset();
                    }
                    return;
                }

                // If lists/tables output
                if (resultContainer) {
                    if (!res.data || (Array.isArray(res.data) && res.data.length === 0)) {
                        resultContainer.innerHTML = '<p style="color: #666;">No records returned.</p>';
                        return;
                    }

                    let records = Array.isArray(res.data) ? res.data : [res.data];

                    // Subforms specific rendering
                    if (records[0] && records[0].stage_history_rows) {
                        const deal = res.data.deal;
                        const rows = res.data.stage_history_rows;
                        
                        let html = `<h4>Deal: ${deal.deal_name || deal.Deal_Name}</h4>`;
                        if (rows.length === 0) {
                            html += '<p style="color: #666;">No stage history rows found.</p>';
                        } else {
                            html += `<h5>Stage History Subform Rows:</h5>`;
                            html += `<table class="table">
                                <thead>
                                    <tr>
                                        <th>Stage ID</th>
                                        <th>Amount</th>
                                        <th>Probability</th>
                                        <th>Expected Revenue</th>
                                        <th>Close Date</th>
                                    </tr>
                                </thead>
                                <tbody>`;
                            rows.forEach(r => {
                                html += `<tr>
                                    <td>${r.stage_id}</td>
                                    <td>$${r.amount}</td>
                                    <td>${r.probability}%</td>
                                    <td>$${r.expected_revenue}</td>
                                    <td>${r.close_date}</td>
                                </tr>`;
                            });
                            html += '</tbody></table>';
                        }
                        resultContainer.innerHTML = html;
                        const engineLabel = res.mode === 'native' ? ' (Native API)' : ' (Zoho Model)';
                        showToast("Stage history subform loaded successfully!" + engineLabel, "success");
                        return;
                    }

                    // Standard listing table
                    let tableHtml = `<table class="table">
                        <thead>
                            <tr>`;
                    
                    const firstItem = records[0];
                    const keys = Object.keys(firstItem).filter(k => typeof firstItem[k] !== 'object' && k !== 'description');
                    
                    keys.forEach(k => {
                        tableHtml += `<th>${k.replace(/_/g, ' ').toUpperCase()}</th>`;
                    });
                    
                    tableHtml += `</tr></thead><tbody>`;

                    records.forEach(item => {
                        tableHtml += `<tr>`;
                        keys.forEach(k => {
                            tableHtml += `<td>${item[k] !== null ? item[k] : ''}</td>`;
                        });
                        tableHtml += `</tr>`;
                    });

                    tableHtml += `</tbody></table>`;
                    resultContainer.innerHTML = tableHtml;
                    
                    const engineLabel = res.mode === 'native' ? ' (Native API)' : ' (Zoho Model)';
                    if (action === 'get_relations') {
                        showToast("Related contacts loaded successfully!" + engineLabel, "success");
                    } else if (action === 'coql_query') {
                        showToast("COQL query executed successfully!" + engineLabel, "success");
                    } else if (action === 'bulk_collections') {
                        showToast("Bulk collection imported successfully!" + engineLabel, "success");
                    } else if (action === 'search_contact') {
                        showToast("Contact search executed successfully!" + engineLabel, "success");
                    }
                }
            })
            .catch(err => {
                loader.style.display = 'none';
                const errorMsg = "System Error: " + err.message;
                showToast(errorMsg, "error");
                if (resultContainer) {
                    resultContainer.innerHTML = `<div style="color: #842029; background-color: #f8d7da; border: 1px solid #f5c2c7; padding: 15px; border-radius: 4px;">${errorMsg}</div>`;
                }
            });
        }
    </script>
</body>
</html>
