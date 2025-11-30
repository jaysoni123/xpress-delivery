<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\JsonResponse;

class UserController extends Controller
{
    /**
     * Display a listing of users.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $users = User::select(['id', 'name', 'email', 'role', 'status', 'created_at'])->where('role','user');

            return DataTables::of($users)
                ->addIndexColumn()
                ->addColumn('role', function($user) {
                    return '<span class="role-badge bg-' . 
                        ($user->role === 'admin' ? 'admin' : 
                         ($user->role === 'manager' ? 'manager' : 'user')) . 
                        '">' . ucfirst($user->role) . '</span>';
                })
                ->addColumn('status', function($user) {
                    return '<span class="status-badge bg-' . 
                        ($user->status === 'active' ? 'success' : 'danger') . 
                        '">' . ucfirst($user->status) . '</span>';
                })
                ->addColumn('created_at', function($user) {
                    return $user->created_at->format('M d, Y');
                })
                ->addColumn('action', function($user) {
                    return $this->getActionButtons($user);
                })
                ->filter(function($query) use ($request) {
                    if ($request->has('search') && !empty($request->search['value'])) {
                        $search = $request->search['value'];
                        $query->where(function($q) use ($search) {
                            $q->where('name', 'like', "%{$search}%")
                              ->orWhere('email', 'like', "%{$search}%")
                              ->orWhere('role', 'like', "%{$search}%");
                        });
                    }
                })
                ->orderColumn('id', 'id $1')
                ->rawColumns(['role', 'status', 'action'])
                ->make(true);
        }

        return view('admin.users.index');
    }

    /**
     * Display the specified user.
     */
    public function show(User $user): JsonResponse
    {
        $html = view('admin.users.partials.user-details', compact('user'))->render();
        
        return response()->json([
            'success' => true,
            'html' => $html
        ]);
    }

    /**
     * Deactivate the specified user.
     */
    public function deactivate(User $user): JsonResponse
    {
        $user->update(['status' => 'inactive']);
        
        return response()->json([
            'success' => true,
            'message' => 'User deactivated successfully.'
        ]);
    }

    /**
     * Activate the specified user.
     */
    public function activate(User $user): JsonResponse
    {
        $user->update(['status' => 'active']);
        
        return response()->json([
            'success' => true,
            'message' => 'User activated successfully.'
        ]);
    }

    /**
     * Generate action buttons for user table.
     */
    private function getActionButtons(User $user): string
    {
        $buttons = '
        <div class="btn-group">
            <button type="button" class="btn btn-sm btn-primary dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                Actions
            </button>
            <ul class="dropdown-menu">
                <li><a class="dropdown-item view-user-details" href="#" data-id="' . $user->id . '" data-action="view-user-details"><i class="fas fa-eye"></i> View Details</a></li>
                <li><hr class="dropdown-divider"></li>';

        if ($user->status === 'active') {
            $buttons .= '<li><a class="dropdown-item deactivate-user" href="#" data-id="' . $user->id . '" data-action="deactivate-user"><i class="fas fa-user-slash"></i> Deactivate</a></li>';
        } else {
            $buttons .= '<li><a class="dropdown-item activate-user" href="#" data-id="' . $user->id . '" data-action="activate-user"><i class="fas fa-user-check"></i> Activate</a></li>';
        }

        $buttons .= '
            </ul>
        </div>';

        return $buttons;
    }
}