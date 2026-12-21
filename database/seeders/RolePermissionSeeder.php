<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Predefined system roles.
        $roles = [
            ['role_name' => 'Super Admin', 'role_code' => 'super_admin', 'description' => 'Full system access'],
            ['role_name' => 'Branch Admin', 'role_code' => 'branch_admin', 'description' => 'Full operational access to assigned branch'],
            ['role_name' => 'Manager', 'role_code' => 'manager', 'description' => 'Manage daily branch operations'],
            ['role_name' => 'Cashier', 'role_code' => 'cashier', 'description' => 'Manage POS and billing'],
            ['role_name' => 'Staff', 'role_code' => 'staff', 'description' => 'Perform assigned daily tasks'],
        ];

        foreach ($roles as $roleData) {
            Role::updateOrCreate(
                ['role_code' => $roleData['role_code']],
                array_merge($roleData, [
                    'is_system_role' => true,
                    'is_active' => true,
                ])
            );
        }

        // Existing permission codes are retained for backward compatibility.
        $legacy = [
            ['dashboard.view', 'View Dashboard', 'dashboard'],
            ['orders.view', 'View Orders', 'orders'],
            ['orders.create', 'Create Orders', 'orders'],
            ['orders.update', 'Update Orders', 'orders'],
            ['orders.cancel', 'Cancel Orders', 'orders'],
            ['pos.access', 'Access POS', 'pos'],
            ['customers.view', 'View Customers', 'customers'],
            ['customers.create', 'Create Customers', 'customers'],
            ['customers.update', 'Update Customers', 'customers'],
            ['products.view', 'View Products', 'products'],
            ['products.create', 'Create Products', 'products'],
            ['products.update', 'Update Products', 'products'],
            ['products.delete', 'Delete Products', 'products'],
            ['categories.manage', 'Manage Categories', 'categories'],
            ['inventory.view', 'View Inventory', 'inventory'],
            ['inventory.manage', 'Manage Inventory', 'inventory'],
            ['inventory.approve', 'Approve Stock Adjustments', 'inventory'],
            ['suppliers.manage', 'Manage Suppliers', 'suppliers'],
            ['purchases.view', 'View Purchases', 'purchases'],
            ['purchases.create', 'Create Purchases', 'purchases'],
            ['purchases.update', 'Update Purchases', 'purchases'],
            ['employees.view', 'View Employees', 'employees'],
            ['employees.manage', 'Manage Employees', 'employees'],
            ['expenses.view', 'View Expenses', 'expenses'],
            ['expenses.manage', 'Manage Expenses', 'expenses'],
            ['reports.view', 'View Reports', 'reports'],
            ['reports.export', 'Export Reports', 'reports'],
            ['coupons.view', 'View Coupons', 'coupons'],
            ['coupons.create', 'Create Coupons', 'coupons'],
            ['coupons.update', 'Update Coupons', 'coupons'],
            ['coupons.delete', 'Delete Coupons', 'coupons'],
            ['branches.manage', 'Manage Branches', 'administration'],
            ['company.settings.manage', 'Manage Company Settings', 'administration'],
        ];

        foreach ($legacy as [$code, $name, $module]) {
            Permission::updateOrCreate(
                ['permission_code' => $code],
                [
                    'permission_name' => $name,
                    'module' => $module,
                ]
            );
        }

        // Detailed Module -> Submodule -> Action permission catalog.
        // Each action creates an independent permission.
        $matrix = [
            'dashboard' => [
                'overview' => [
                    'view' => 'View Dashboard',
                ],
            ],

            'pos' => [
                'billing' => [
                    'view' => 'View POS Billing',
                    'add' => 'Create Bills',
                    'checkout' => 'Process Checkout',
                    'discount' => 'Apply Discounts',
                    'hold' => 'Hold Bills',
                    'resume' => 'Resume Held Bills',
                    'refund' => 'Process Refunds',
                    'print' => 'Print Invoices',
                ],
                'sales_history' => [
                    'view' => 'View POS Sales History',
                ],
                'pos_settings' => [
                    'view' => 'View POS Settings',
                    'edit' => 'Edit POS Settings',
                ],
            ],

            'orders' => [
                'order_list' => [
                    'view' => 'View Orders',
                    'add' => 'Create Orders',
                    'edit' => 'Edit Orders',
                    'delete' => 'Delete Orders',
                    'process' => 'Process Orders',
                    'complete' => 'Complete Orders',
                    'cancel' => 'Cancel Orders',
                    'print' => 'Print Order Invoices',
                ],
                'custom_cake_orders' => [
                    'view' => 'View Custom Cake Orders',
                    'add' => 'Create Custom Cake Orders',
                    'edit' => 'Edit Custom Cake Orders',
                    'delete' => 'Delete Custom Cake Orders',
                    'quotation' => 'Create Quotations',
                    'send_quotation' => 'Send Quotations',
                    'process' => 'Process Custom Cake Orders',
                    'complete' => 'Complete Custom Cake Orders',
                    'cancel' => 'Cancel Custom Cake Orders',
                ],
            ],

            'customers' => [
                'customer_list' => [
                    'view' => 'View Customer List',
                    'add' => 'Add Customers',
                    'edit' => 'Edit Customers',
                    'delete' => 'Delete Customers',
                ],
                'customer_ledger' => [
                    'view' => 'View Customer Ledger',
                    'print' => 'Print Customer Ledger',
                ],
                'customer_payments' => [
                    'view' => 'View Customer Payments',
                    'add' => 'Record Customer Payments',
                    'edit' => 'Edit Customer Payments',
                    'refund' => 'Refund Customer Payments',
                    'print' => 'Print Payment Receipts',
                ],
            ],

            'coupons' => [
                'coupon_list' => [
                    'view' => 'View Coupons',
                    'add' => 'Add Coupons',
                    'edit' => 'Edit Coupons',
                    'delete' => 'Delete Coupons',
                    'activate' => 'Activate or Deactivate Coupons',
                ],
            ],

            'categories' => [
                'category_list' => [
                    'view' => 'View Categories',
                    'add' => 'Add Categories',
                    'edit' => 'Edit Categories',
                    'delete' => 'Delete Categories',
                ],
            ],

            'products' => [
                'product_list' => [
                    'view' => 'View Products',
                    'add' => 'Add Products',
                    'edit' => 'Edit Products',
                    'delete' => 'Delete Products',
                ],
            ],

            'inventory' => [
                'raw_materials' => [
                    'view' => 'View Raw Materials',
                    'add' => 'Add Raw Materials',
                    'edit' => 'Edit Raw Materials',
                    'delete' => 'Delete Raw Materials',
                ],
                'finished_goods' => [
                    'view' => 'View Finished Goods',
                    'add' => 'Add Finished Goods',
                    'edit' => 'Edit Finished Goods',
                    'delete' => 'Delete Finished Goods',
                ],
                'stock_operations' => [
                    'view' => 'View Stock Operations',
                    'add' => 'Create Stock Operations',
                    'adjust' => 'Adjust Stock',
                    'transfer' => 'Transfer Stock',
                    'approve' => 'Approve Stock Adjustments',
                    'print' => 'Print Stock Records',
                ],
                'wastage' => [
                    'view' => 'View Wastage',
                    'add' => 'Record Wastage',
                    'edit' => 'Edit Wastage',
                    'delete' => 'Delete Wastage',
                    'approve' => 'Approve Wastage',
                ],
                'stock_ledger' => [
                    'view' => 'View Stock Ledger',
                    'export' => 'Export Stock Ledger',
                    'print' => 'Print Stock Ledger',
                ],
            ],

            'suppliers' => [
                'supplier_list' => [
                    'view' => 'View Suppliers',
                    'add' => 'Add Suppliers',
                    'edit' => 'Edit Suppliers',
                    'delete' => 'Delete Suppliers',
                ],
            ],

            'purchases' => [
                'purchase_list' => [
                    'view' => 'View Purchases',
                    'add' => 'Create Purchases',
                    'edit' => 'Edit Purchases',
                    'delete' => 'Delete Purchases',
                    'approve' => 'Approve Purchases',
                    'receive' => 'Receive Stock',
                    'print' => 'Print Purchase Records',
                ],
            ],

            'recipes' => [
                'recipe_management' => [
                    'view' => 'View Recipes',
                    'add' => 'Create Recipes',
                    'edit' => 'Edit Recipes',
                    'delete' => 'Delete Recipes',
                    'activate' => 'Activate Recipes',
                    'calculate' => 'Calculate Recipe Batches',
                    'view_versions' => 'View Recipe Versions',
                ],
            ],

            'employees' => [
                'employee_list' => [
                    'view' => 'View Employees',
                    'add' => 'Add Employees',
                    'edit' => 'Edit Employees',
                    'delete' => 'Delete Employees',
                ],
                'employee_payments' => [
                    'view' => 'View Employee Payments',
                    'add' => 'Add Employee Payments',
                    'edit' => 'Edit Employee Payments',
                    'delete' => 'Delete Employee Payments',
                    'approve' => 'Approve Employee Payments',
                    'print' => 'Print Employee Payment Records',
                ],
            ],

            'expenses' => [
                'expense_list' => [
                    'view' => 'View Expenses',
                    'add' => 'Add Expenses',
                    'edit' => 'Edit Expenses',
                    'delete' => 'Delete Expenses',
                    'approve' => 'Approve Expenses',
                    'export' => 'Export Expenses',
                    'print' => 'Print Expenses',
                ],
                'expense_categories' => [
                    'view' => 'View Expense Categories',
                    'add' => 'Add Expense Categories',
                    'edit' => 'Edit Expense Categories',
                    'delete' => 'Delete Expense Categories',
                ],
            ],

            'reports' => [
                'report_dashboard' => [
                    'view' => 'View Reports Dashboard',
                    'export' => 'Export Reports Dashboard',
                    'print' => 'Print Reports Dashboard',
                ],
                'payment_report' => [
                    'view' => 'View Payment Reports',
                    'export' => 'Export Payment Reports',
                    'print' => 'Print Payment Reports',
                ],
                'sales_transactions' => [
                    'view' => 'View Sales Transactions',
                    'export' => 'Export Sales Transactions',
                    'print' => 'Print Sales Transactions',
                ],
                'profit_loss' => [
                    'view' => 'View Profit and Loss',
                    'export' => 'Export Profit and Loss',
                    'print' => 'Print Profit and Loss',
                ],
                'daily_reports' => [
                    'view' => 'View Daily Reports',
                    'export' => 'Export Daily Reports',
                    'print' => 'Print Daily Reports',
                ],
                'monthly_reports' => [
                    'view' => 'View Monthly Reports',
                    'export' => 'Export Monthly Reports',
                    'print' => 'Print Monthly Reports',
                ],
                'product_reports' => [
                    'view' => 'View Product Reports',
                    'export' => 'Export Product Reports',
                    'print' => 'Print Product Reports',
                ],
                'branch_reports' => [
                    'view' => 'View Branch Reports',
                    'export' => 'Export Branch Reports',
                    'print' => 'Print Branch Reports',
                ],
            ],

            'settings' => [
                'branch_profile' => [
                    'view' => 'View Branch Profile',
                    'edit' => 'Edit Branch Profile',
                ],
                'delivery_areas' => [
                    'view' => 'View Delivery Areas',
                    'add' => 'Add Delivery Areas',
                    'edit' => 'Edit Delivery Areas',
                    'delete' => 'Delete Delivery Areas',
                    'activate' => 'Activate or Deactivate Delivery Areas',
                ],
                'security_access' => [
                    'view' => 'View Security Settings',
                    'edit' => 'Edit Security Settings',
                ],
                'backup_recovery' => [
                    'view' => 'View Backup and Recovery',
                    'create' => 'Create Backups',
                    'restore' => 'Restore Backups',
                    'delete' => 'Delete Backups',
                ],
                'activity_logs' => [
                    'view' => 'View Activity Logs',
                    'export' => 'Export Activity Logs',
                ],
            ],
        ];

        $permissionIds = Permission::pluck('id', 'permission_code')->all();

        foreach ($matrix as $module => $submodules) {
            foreach ($submodules as $submodule => $actions) {
                foreach ($actions as $action => $name) {
                    $code = "{$module}.{$submodule}.{$action}";

                    $permission = Permission::updateOrCreate(
                        ['permission_code' => $code],
                        [
                            'permission_name' => $name,
                            'module' => $module,
                        ]
                    );

                    $permissionIds[$code] = $permission->id;
                }
            }
        }

        // Super Admin receives every existing and newly created permission.
        // Other roles are deliberately not synced here.
        $superAdmin = Role::where('role_code', 'super_admin')->firstOrFail();

        $superAdmin->permissions()->sync(
            array_values($permissionIds)
        );

        // Branch Admin receives full operational access through User::hasPermission().
        // Do not assign protected global administration permissions through this seeder.
        // Manager, Cashier, Staff and custom-role assignments remain unchanged.
    }
}








