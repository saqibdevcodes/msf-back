<?php

use App\Http\Controllers\AssignmentController;
use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BankDetailController;
use App\Http\Controllers\BranchController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\GadgetInventoryController;
use App\Http\Controllers\MediaController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ProjectFileController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\ReviewMediaController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\ShopperController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes — Mystery Shopping Field Management
|--------------------------------------------------------------------------
| Public:      POST /api/auth/login
| Auth guard:  auth:sanctum  (Sanctum token)
| Role guard:  role:admin | role:admin,supervisor | role:shopper
|--------------------------------------------------------------------------
*/

// ─── Public ───────────────────────────────────────────────────────────────────
Route::prefix('auth')->group(function () {
    Route::post('login', [AuthController::class, 'login']);
});

// ─── Authenticated ─────────────────────────────────────────────────────────────
Route::middleware('auth:sanctum')->group(function () {

    // ── Auth ──────────────────────────────────────────────────────────────────
    Route::prefix('auth')->group(function () {
        Route::post('logout',          [AuthController::class, 'logout']);
        Route::get('me',               [AuthController::class, 'me']);
        Route::put('change-password',  [AuthController::class, 'changePassword']);

        // Admin only – register any user
        Route::post('register', [AuthController::class, 'register'])
            ->middleware('role:admin');
    });

    // ── Roles (read-only, admin only) ─────────────────────────────────────────
    Route::middleware('role:admin')->group(function () {
        Route::get('roles',      [RoleController::class, 'index']);
        Route::get('roles/{id}', [RoleController::class, 'show']);
    });

    // ── Users ─────────────────────────────────────────────────────────────────
    Route::middleware('role:admin,supervisor')->prefix('users')->group(function () {
        Route::get('/',               [UserController::class, 'index']);
        Route::get('{id}',            [UserController::class, 'show']);
    });
    Route::middleware('role:admin')->prefix('users')->group(function () {
        Route::post('/',              [UserController::class, 'store']);
        Route::put('{id}',            [UserController::class, 'update']);
        Route::delete('{id}',         [UserController::class, 'destroy']);
        Route::patch('{id}/status',   [UserController::class, 'updateStatus']);
        Route::put('{id}/change-password', [UserController::class, 'changePassword']);
    });

    // ── Gadgets ───────────────────────────────────────────────────────────────
    Route::middleware('role:admin')->prefix('gadgets')->group(function () {
        Route::get('/',       [GadgetInventoryController::class, 'index']);
        Route::post('/',      [GadgetInventoryController::class, 'store']);
        Route::get('{id}',    [GadgetInventoryController::class, 'show']);
        Route::put('{id}',    [GadgetInventoryController::class, 'update']);
        Route::delete('{id}', [GadgetInventoryController::class, 'destroy']);
    });

    // ── Shoppers (admin manages, supervisor views) ────────────────────────────
    Route::middleware('role:admin,supervisor')->prefix('shoppers')->group(function () {
        Route::get('/',           [ShopperController::class, 'index']);
        Route::get('{id}',        [ShopperController::class, 'show']);
        Route::get('{id}/assignments', [ShopperController::class, 'assignments']);
        Route::get('{id}/earnings',    [ShopperController::class, 'earnings']);
    });
    Route::middleware('role:admin')->prefix('shoppers')->group(function () {
        Route::post('/',      [ShopperController::class, 'store']);
        Route::put('{id}',    [ShopperController::class, 'update']);
        Route::delete('{id}', [ShopperController::class, 'destroy']);

        Route::get('all-bank-details', [BankDetailController::class, 'bankDetails']);
    });

    // ── Shopper — self service (Android) ──────────────────────────────────────
    Route::middleware('role:shopper')->prefix('shopper')->group(function () {
        Route::get('me',           [ShopperController::class, 'myProfile']);
        Route::get('assignments',  [AssignmentController::class, 'myAssignments']);
        Route::get('payments',     [PaymentController::class, 'myPayments']);
        Route::get('bank-details', [BankDetailController::class, 'myBankDetails']);
    });

    // ── Projects ──────────────────────────────────────────────────────────────
    Route::middleware('role:admin,supervisor')->prefix('projects')->group(function () {
        Route::get('/',            [ProjectController::class, 'index']);
        Route::get('{id}',         [ProjectController::class, 'show']);
        Route::get('{id}/stats',   [ProjectController::class, 'stats']);
        Route::get('{id}/branches',[BranchController::class, 'index']);
        Route::get('{id}/files',   [ProjectFileController::class, 'index']);
    });
    Route::middleware('role:admin')->prefix('projects')->group(function () {
        Route::post('/',           [ProjectController::class, 'store']);
        Route::put('{id}',         [ProjectController::class, 'update']);
        Route::delete('{id}',      [ProjectController::class, 'destroy']);
        Route::post('{id}/branches', [BranchController::class, 'store']);
    });
    // Shopper can also list files (instructions/scripts)
    Route::middleware('role:shopper')->prefix('projects')->group(function () {
        Route::get('{id}/files',   [ProjectFileController::class, 'index']);
    });
    // Project files — admin/supervisor upload, admin deletes
    Route::middleware('role:admin,supervisor')->group(function () {
        Route::post('projects/{id}/files',  [ProjectFileController::class, 'store']);
    });
    Route::middleware('role:admin')->group(function () {
        Route::delete('project-files/{id}', [ProjectFileController::class, 'destroy']);
    });

    // ── Branches ──────────────────────────────────────────────────────────────
    Route::middleware('role:admin,supervisor')->prefix('branches')->group(function () {
        Route::get('{id}',    [BranchController::class, 'show']);
        Route::put('{id}',    [BranchController::class, 'update']);
    });
    Route::middleware('role:admin')->prefix('branches')->group(function () {
        Route::delete('{id}', [BranchController::class, 'destroy']);
        Route::post('{id}/qr',[BranchController::class, 'generateQr']);
    });
    // Shopper validates QR or task code on-site
    Route::middleware('role:shopper')->prefix('branches')->group(function () {
        Route::get('{id}',                        [BranchController::class, 'show']);
        Route::post('{id}/validate-qr',           [BranchController::class, 'validateQr']);
        Route::post('{id}/validate-task-code',    [BranchController::class, 'validateTaskCode']);
    });

    // ── Assignments ───────────────────────────────────────────────────────────
    Route::middleware('role:admin,supervisor')->prefix('assignments')->group(function () {
        Route::get('/',       [AssignmentController::class, 'index']);
        Route::post('/',      [AssignmentController::class, 'store']);
        Route::get('{id}',    [AssignmentController::class, 'show']);
        Route::put('{id}',    [AssignmentController::class, 'update']);
        Route::patch('{id}/approve', [AssignmentController::class, 'approve']);
        Route::patch('{id}/reject',  [AssignmentController::class, 'reject']);
    });
    Route::middleware('role:admin')->prefix('assignments')->group(function () {
        Route::delete('{id}', [AssignmentController::class, 'destroy']);
    });
    // Shopper lifecycle
    Route::middleware('role:shopper')->prefix('assignments')->group(function () {
        Route::get('{id}',           [AssignmentController::class, 'show']);
        Route::patch('{id}/start',   [AssignmentController::class, 'start']);
        Route::patch('{id}/submit',  [AssignmentController::class, 'submit']);
    });

    // ── Media ─────────────────────────────────────────────────────────────────
    // Shopper uploads
    Route::middleware('role:shopper')->group(function () {
        Route::post('assignments/{assignmentId}/media', [MediaController::class, 'store']);
        Route::delete('media/{id}',                     [MediaController::class, 'destroy']);
    });
    // Admin/supervisor view
    Route::middleware('role:admin,supervisor')->group(function () {
        Route::get('assignments/{assignmentId}/media',  [MediaController::class, 'index']);
        Route::get('media/{id}',                        [MediaController::class, 'show']);
        Route::delete('media/{id}',                     [MediaController::class, 'destroy'])->withoutMiddleware('role:admin,supervisor');
    });
    // Shopper also views own
    Route::middleware('role:shopper')->group(function () {
        Route::get('assignments/{assignmentId}/media',  [MediaController::class, 'index']);
        Route::get('media/{id}',                        [MediaController::class, 'show']);
    });

    // ── Expenses ──────────────────────────────────────────────────────────────
    Route::middleware('role:shopper')->group(function () {
        Route::post('assignments/{assignmentId}/expenses', [ExpenseController::class, 'store']);
        Route::delete('expenses/{id}',                     [ExpenseController::class, 'destroy']);
    });
    Route::middleware('role:admin,supervisor')->group(function () {
        Route::get('assignments/{assignmentId}/expenses',  [ExpenseController::class, 'index']);
        Route::get('expenses/{id}',                        [ExpenseController::class, 'show']);
        Route::patch('expenses/{id}/approve',              [ExpenseController::class, 'approve']);
        Route::patch('expenses/{id}/reject',               [ExpenseController::class, 'reject']);
    });
    Route::middleware('role:shopper')->group(function () {
        Route::get('assignments/{assignmentId}/expenses',  [ExpenseController::class, 'index']);
        Route::get('expenses/{id}',                        [ExpenseController::class, 'show']);
    });

    // ── Reviews ───────────────────────────────────────────────────────────────
    Route::middleware('role:admin,shopper')->group(function () {
        Route::post('assignments/{assignmentId}/reviews', [ReviewController::class, 'store']);
    });
    Route::middleware('role:admin,supervisor,shopper')->group(function () {
        Route::get('assignments/{assignmentId}/reviews',  [ReviewController::class, 'index']);
        Route::get('reviews/{id}',                        [ReviewController::class, 'show']);
    });
    Route::middleware('role:admin')->group(function () {
        Route::delete('reviews/{id}', [ReviewController::class, 'destroy']);
    });
    // Review media
    Route::middleware('role:admin,shopper')->group(function () {
        Route::post('reviews/{reviewId}/media',  [ReviewMediaController::class, 'store']);
        Route::delete('review-media/{id}',       [ReviewMediaController::class, 'destroy']);
    });

    // ── Payments ──────────────────────────────────────────────────────────────
    Route::middleware('role:admin,supervisor')->prefix('payments')->group(function () {
        Route::get('/',          [PaymentController::class, 'index']);
        Route::get('{id}',       [PaymentController::class, 'show']);
    });
    Route::middleware('role:admin')->prefix('payments')->group(function () {
        Route::post('/',               [PaymentController::class, 'store']);
        Route::post('calculate',       [PaymentController::class, 'calculate']);
        Route::patch('{id}/approve',   [PaymentController::class, 'approve']);
        Route::patch('{id}/mark-paid', [PaymentController::class, 'markPaid']);
    });
    Route::middleware('role:shopper')->prefix('payments')->group(function () {
        Route::get('{id}',             [PaymentController::class, 'show']);
    });

    // ── Bank Details ──────────────────────────────────────────────────────────
    Route::prefix('users/{userId}/bank-details')->group(function () {
        Route::get('/',   [BankDetailController::class, 'index']);
        Route::post('/',  [BankDetailController::class, 'store']);
    });
    Route::prefix('bank-details')->group(function () {
        Route::put('{id}',    [BankDetailController::class, 'update']);
        Route::delete('{id}', [BankDetailController::class, 'destroy']);
    });

    // ── Notifications ─────────────────────────────────────────────────────────
    Route::prefix('notifications')->group(function () {
        Route::get('/',                [NotificationController::class, 'index']);
        Route::get('unread-count',     [NotificationController::class, 'unreadCount']);
        Route::patch('read-all',       [NotificationController::class, 'markAllRead']);
        Route::patch('{id}/read',      [NotificationController::class, 'markRead']);
        Route::delete('{id}',          [NotificationController::class, 'destroy']);
    });

    // ── Audit Logs (admin only) ───────────────────────────────────────────────
    Route::middleware('role:admin')->prefix('audit-logs')->group(function () {
        Route::get('/',    [AuditLogController::class, 'index']);
        Route::get('{id}', [AuditLogController::class, 'show']);
    });

    // ── Dashboard ─────────────────────────────────────────────────────────────
    Route::prefix('dashboard')->group(function () {
        Route::get('admin',   [DashboardController::class, 'adminStats'])
            ->middleware('role:admin,supervisor');
        Route::get('shopper', [DashboardController::class, 'shopperDashboard'])
            ->middleware('role:shopper');
    });
});
