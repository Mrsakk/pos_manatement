@extends('layouts.main')

@section('title', 'My Profile')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">My Profile 👤</h1>
        <p class="page-subtitle">Manage your account settings and preferences</p>
    </div>
</div>

<form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" id="profileForm">
    @csrf
    @method('PUT')
    
    <div class="row g-4">
        <!-- Left Sidebar -->
        <div class="col-lg-4">
            <!-- Profile Card -->
            <div class="profile-card animate-fade-in">
                <div class="profile-cover">
                    <div class="profile-cover-pattern"></div>
                </div>
                <div class="profile-body text-center">
                    <div class="profile-avatar-wrapper">
                        <div class="profile-avatar mb-3 position-relative">
                            <div class="avatar-upload">
                                @if(auth()->user()->profile_image)
                                    <img src="{{ Storage::url(auth()->user()->profile_image) }}" alt="Profile" 
                                         class="rounded-circle" id="previewImage"
                                         style="width: 140px; height: 140px; object-fit: cover; border: 5px solid white;">
                                @else
                                    <div class="avatar-placeholder rounded-circle d-flex align-items-center justify-content-center mx-auto"
                                         id="previewImage"
                                         style="width: 140px; height: 140px; background: linear-gradient(135deg, var(--primary), var(--purple)); border: 5px solid white;">
                                        <span style="font-size: 56px; font-weight: 700; color: white;">
                                            {{ substr(auth()->user()->name, 0, 1) }}
                                        </span>
                                    </div>
                                @endif
                                <label for="profile_image" class="avatar-upload-btn">
                                    <i class="fas fa-camera"></i>
                                </label>
                                <input type="file" name="profile_image" id="profile_image" class="d-none" 
                                       accept="image/*" onchange="previewProfileImage(this)">
                            </div>
                        </div>
                    </div>
                    <h3 class="mb-1 fw-bold">{{ auth()->user()->name }}</h3>
                    <p class="text-muted mb-3">{{ auth()->user()->email }}</p>
                    <span class="profile-badge">
                        <i class="fas fa-shield-alt me-1"></i> Administrator
                    </span>
                    
                    <!-- Profile Stats -->
                    <div class="profile-stats mt-4">
                        <div class="stat-item">
                            <div class="stat-icon" style="background: linear-gradient(135deg, rgba(99,102,241,0.15), rgba(139,92,246,0.1));">
                                <i class="fas fa-shopping-bag" style="color: var(--primary);"></i>
                            </div>
                            <div class="stat-number">{{ $user->orders->count() }}</div>
                            <div class="stat-label">Orders</div>
                        </div>
                        <div class="stat-divider"></div>
                        <div class="stat-item">
                            <div class="stat-icon" style="background: linear-gradient(135deg, rgba(16,185,129,0.15), rgba(52,211,153,0.1));">
                                <i class="fas fa-dollar-sign" style="color: var(--success);"></i>
                            </div>
                            <div class="stat-number">${{ number_format($user->orders->sum('total'), 0) }}</div>
                            <div class="stat-label">Total Sales</div>
                        </div>
                        <div class="stat-divider"></div>
                        <div class="stat-item">
                            <div class="stat-icon" style="background: linear-gradient(135deg, rgba(6,182,212,0.15), rgba(34,211,238,0.1));">
                                <i class="fas fa-calendar-alt" style="color: var(--info);"></i>
                            </div>
                            <div class="stat-number">{{ $user->created_at->diffForHumans(null, true) }}</div>
                            <div class="stat-label">Member</div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Security Card -->
            <div class="card mt-4 animate-fade-in" style="animation-delay: 0.1s; border-radius: 24px; overflow: hidden;">
                <div class="card-header" style="background: linear-gradient(135deg, #f8fafc, #e2e8f0); padding: 20px 24px;">
                    <span><i class="fas fa-shield-alt" style="color: var(--purple);"></i> Security</span>
                </div>
                <div class="card-body p-0">
                    <a href="#" class="security-item" data-bs-toggle="modal" data-bs-target="#changePasswordModal">
                        <div class="security-icon" style="background: linear-gradient(135deg, var(--primary), var(--purple));">
                            <i class="fas fa-key"></i>
                        </div>
                        <div class="security-content">
                            <div class="security-title">Change Password</div>
                            <div class="security-desc">Update your account password</div>
                        </div>
                        <i class="fas fa-chevron-right security-arrow"></i>
                    </a>
                    <a href="#" class="security-item">
                        <div class="security-icon" style="background: linear-gradient(135deg, var(--success), #059669);">
                            <i class="fas fa-mobile-alt"></i>
                        </div>
                        <div class="security-content">
                            <div class="security-title">Two-Factor Auth</div>
                            <div class="security-desc">Enable 2FA for extra security</div>
                        </div>
                        <i class="fas fa-chevron-right security-arrow"></i>
                    </a>
                    <a href="#" class="security-item border-0">
                        <div class="security-icon" style="background: linear-gradient(135deg, var(--info), #0891b2);">
                            <i class="fas fa-history"></i>
                        </div>
                        <div class="security-content">
                            <div class="security-title">Login History</div>
                            <div class="security-desc">View recent login activity</div>
                        </div>
                        <i class="fas fa-chevron-right security-arrow"></i>
                    </a>
                </div>
            </div>
            
            <!-- Documentation Card -->
            <div class="card mt-4 animate-fade-in" style="animation-delay: 0.15s; border-radius: 24px; overflow: hidden;">
                <div class="card-header" style="background: linear-gradient(135deg, #f8fafc, #e2e8f0); padding: 20px 24px;">
                    <span><i class="fas fa-book" style="color: var(--warning);"></i> Documentation</span>
                </div>
                <div class="card-body">
                    <div class="doc-box">
                        <div class="doc-icon">
                            <i class="fas fa-file-pdf"></i>
                        </div>
                        <div class="doc-content">
                            <h5>User Guide</h5>
                            <p>Complete documentation of the system</p>
                        </div>
                    </div>
                    <a href="{{ route('documentation.english') }}" class="btn btn-primary w-100 mt-3" style="border-radius: 14px; padding: 14px;">
                        <i class="fas fa-download me-2"></i> Download Documentation
                    </a>
                    <small class="text-muted d-block mt-3 text-center">
                        <i class="fas fa-info-circle me-1"></i> 
                        ឯកសារពេញលេញនៃប្រព័ន្ធ
                    </small>
                </div>
            </div>
        </div>
        
        <!-- Right Content -->
        <div class="col-lg-8">
            <!-- Personal Info Card -->
            <div class="card animate-fade-in" style="animation-delay: 0.2s; border-radius: 24px; overflow: hidden;">
                <div class="card-header" style="background: linear-gradient(135deg, #f8fafc, #e2e8f0); padding: 24px;">
                    <span><i class="fas fa-user" style="color: var(--primary);"></i> Personal Information</span>
                    <span class="badge badge-primary px-3 py-2"><i class="fas fa-edit me-1"></i> Editable</span>
                </div>
                <div class="card-body" style="padding: 28px;">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">
                                    <i class="fas fa-user me-2" style="color: var(--primary);"></i>Full Name
                                </label>
                                <input type="text" name="name" class="form-control" value="{{ old('name', auth()->user()->name) }}" required 
                                       style="border-radius: 14px; padding: 16px 18px;">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">
                                    <i class="fas fa-envelope me-2" style="color: var(--primary);"></i>Email Address
                                </label>
                                <input type="email" name="email" class="form-control" value="{{ old('email', auth()->user()->email) }}" required
                                       style="border-radius: 14px; padding: 16px 18px;">
                            </div>
                        </div>
                    </div>
                    <div class="row g-4 mt-2">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">
                                    <i class="fas fa-user-shield me-2" style="color: var(--purple);"></i>Role
                                </label>
                                <input type="text" class="form-control" value="Administrator" disabled
                                       style="border-radius: 14px; padding: 16px 18px; background: linear-gradient(135deg, rgba(139,92,246,0.1), rgba(139,92,246,0.05));">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">
                                    <i class="fas fa-calendar-alt me-2" style="color: var(--info);"></i>Member Since
                                </label>
                                <input type="text" class="form-control" value="{{ auth()->user()->created_at->format('M d, Y') }}" disabled
                                       style="border-radius: 14px; padding: 16px 18px; background: linear-gradient(135deg, rgba(6,182,212,0.1), rgba(6,182,212,0.05));">
                            </div>
                        </div>
                    </div>
                    <div class="mt-4 pt-4" style="border-top: 2px dashed var(--border-color);">
                        <div class="d-flex gap-3">
                            <button type="submit" class="btn btn-primary" style="border-radius: 14px; padding: 14px 28px;">
                                <i class="fas fa-save me-2"></i> Update Profile
                            </button>
                            <button type="reset" class="btn btn-outline-secondary" style="border-radius: 14px; padding: 14px 28px;">
                                <i class="fas fa-undo me-2"></i> Reset
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Notification Preferences Card -->
            <div class="card mt-4 animate-fade-in" style="animation-delay: 0.3s; border-radius: 24px; overflow: hidden;">
                <div class="card-header" style="background: linear-gradient(135deg, #f8fafc, #e2e8f0); padding: 24px;">
                    <span><i class="fas fa-bell" style="color: var(--warning);"></i> Notification Preferences</span>
                </div>
                <div class="card-body" style="padding: 28px;">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <div class="notification-setting">
                                <div class="notification-info">
                                    <div class="notification-icon" style="background: linear-gradient(135deg, var(--primary), var(--purple));">
                                        <i class="fas fa-envelope"></i>
                                    </div>
                                    <div>
                                        <div class="fw-bold">Email Notifications</div>
                                        <small class="text-muted">Receive order notifications via email</small>
                                    </div>
                                </div>
                                <input type="checkbox" class="switch-input" checked>
                            </div>
                            <div class="notification-setting">
                                <div class="notification-info">
                                    <div class="notification-icon" style="background: linear-gradient(135deg, var(--danger), #dc2626);">
                                        <i class="fas fa-box"></i>
                                    </div>
                                    <div>
                                        <div class="fw-bold">Low Stock Alerts</div>
                                        <small class="text-muted">Get notified when stock is running low</small>
                                    </div>
                                </div>
                                <input type="checkbox" class="switch-input" checked>
                            </div>
                            <div class="notification-setting border-0 pb-0">
                                <div class="notification-info">
                                    <div class="notification-icon" style="background: linear-gradient(135deg, var(--info), #0891b2);">
                                        <i class="fas fa-chart-line"></i>
                                    </div>
                                    <div>
                                        <div class="fw-bold">Daily Reports</div>
                                        <small class="text-muted">Receive daily sales summary</small>
                                    </div>
                                </div>
                                <input type="checkbox" class="switch-input">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="notification-setting">
                                <div class="notification-info">
                                    <div class="notification-icon" style="background: linear-gradient(135deg, var(--success), #059669);">
                                        <i class="fas fa-shopping-cart"></i>
                                    </div>
                                    <div>
                                        <div class="fw-bold">New Orders</div>
                                        <small class="text-muted">Browser notifications for new orders</small>
                                    </div>
                                </div>
                                <input type="checkbox" class="switch-input" checked>
                            </div>
                            <div class="notification-setting">
                                <div class="notification-info">
                                    <div class="notification-icon" style="background: linear-gradient(135deg, var(--purple), #7c3aed);">
                                        <i class="fas fa-sync"></i>
                                    </div>
                                    <div>
                                        <div class="fw-bold">System Updates</div>
                                        <small class="text-muted">Get notified about system updates</small>
                                    </div>
                                </div>
                                <input type="checkbox" class="switch-input" checked>
                            </div>
                            <div class="notification-setting border-0 pb-0">
                                <div class="notification-info">
                                    <div class="notification-icon" style="background: linear-gradient(135deg, var(--pink), #db2777);">
                                        <i class="fas fa-bullhorn"></i>
                                    </div>
                                    <div>
                                        <div class="fw-bold">Marketing</div>
                                        <small class="text-muted">Receive promotional emails</small>
                                    </div>
                                </div>
                                <input type="checkbox" class="switch-input">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>

<!-- Change Password Modal -->
<div class="modal fade" id="changePasswordModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: 24px; overflow: hidden;">
            <div class="modal-header" style="background: linear-gradient(135deg, var(--primary), var(--purple)); color: white; padding: 24px;">
                <h5 class="modal-title"><i class="fas fa-key me-2"></i>Change Password</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('profile.password') }}" method="POST">
                @csrf
                <div class="modal-body" style="padding: 28px;">
                    <div class="form-group mb-4">
                        <label class="form-label">
                            <i class="fas fa-lock me-2"></i>Current Password
                        </label>
                        <input type="password" name="current_password" class="form-control" required 
                               placeholder="Enter current password" style="border-radius: 14px; padding: 16px 18px;">
                    </div>
                    <div class="form-group mb-4">
                        <label class="form-label">
                            <i class="fas fa-key me-2"></i>New Password
                        </label>
                        <input type="password" name="password" class="form-control" required 
                               placeholder="Enter new password" style="border-radius: 14px; padding: 16px 18px;">
                    </div>
                    <div class="form-group mb-3">
                        <label class="form-label">
                            <i class="fas fa-check-double me-2"></i>Confirm New Password
                        </label>
                        <input type="password" name="password_confirmation" class="form-control" required 
                               placeholder="Confirm new password" style="border-radius: 14px; padding: 16px 18px;">
                    </div>
                </div>
                <div class="modal-footer" style="padding: 20px 28px; border-top: 1px solid var(--border-color);">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal" style="border-radius: 14px; padding: 12px 24px;">
                        Cancel
                    </button>
                    <button type="submit" class="btn btn-primary" style="border-radius: 14px; padding: 12px 28px;">
                        <i class="fas fa-save me-2"></i> Change Password
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
function previewProfileImage(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            const preview = document.getElementById('previewImage');
            if (preview.tagName === 'IMG') {
                preview.src = e.target.result;
            } else {
                preview.outerHTML = '<img src="' + e.target.result + '" alt="Profile" class="rounded-circle" id="previewImage" style="width: 150px; height: 150px; object-fit: cover;">';
            }
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endsection

<style>
/* Profile Card */
.profile-card {
    background: var(--bg-card);
    border-radius: 24px;
    overflow: hidden;
    box-shadow: 0 10px 40px rgba(0,0,0,0.08);
    border: 1px solid var(--border-color);
    transition: all 0.4s ease;
}

.profile-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 20px 50px rgba(0,0,0,0.12);
}

.profile-cover {
    height: 100px;
    background: linear-gradient(135deg, var(--primary), var(--purple));
    position: relative;
    overflow: hidden;
}

.profile-cover-pattern {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.1'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
}

.profile-body {
    padding: 0 24px 28px;
    margin-top: -50px;
}

.profile-avatar-wrapper {
    position: relative;
    display: inline-block;
}

.profile-avatar .avatar-upload {
    position: relative;
}

.profile-avatar .avatar-upload-btn {
    position: absolute;
    bottom: 0;
    right: 0;
    width: 44px;
    height: 44px;
    background: linear-gradient(135deg, var(--primary), var(--purple));
    color: white;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.3s ease;
    box-shadow: 0 6px 16px rgba(99, 102, 241, 0.4);
    border: 3px solid white;
}

.profile-avatar .avatar-upload-btn:hover {
    transform: scale(1.1) rotate(10deg);
    box-shadow: 0 8px 24px rgba(99, 102, 241, 0.5);
}

.avatar-placeholder {
    box-shadow: 0 8px 24px rgba(99, 102, 241, 0.4);
}

.profile-avatar img {
    box-shadow: 0 8px 24px rgba(99, 102, 241, 0.4);
}

.profile-badge {
    display: inline-flex;
    align-items: center;
    padding: 8px 20px;
    background: linear-gradient(135deg, rgba(99,102,241,0.15), rgba(139,92,246,0.1));
    color: var(--primary);
    border-radius: 30px;
    font-size: 13px;
    font-weight: 700;
    border: 1px solid rgba(99,102,241,0.2);
}

/* Profile Stats */
.profile-stats {
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
    background: linear-gradient(135deg, var(--gray-50), var(--gray-100));
    border-radius: 18px;
    margin-top: 20px;
}

.stat-item {
    flex: 1;
    text-align: center;
}

.stat-icon {
    width: 48px;
    height: 48px;
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 10px;
    font-size: 18px;
}

.stat-number {
    font-size: 20px;
    font-weight: 800;
    color: var(--text-primary);
    margin-bottom: 4px;
}

.stat-label {
    font-size: 12px;
    color: var(--text-secondary);
    font-weight: 500;
}

.stat-divider {
    width: 1px;
    height: 50px;
    background: var(--border-color);
    margin: 0 10px;
}

/* Security Items */
.security-item {
    display: flex;
    align-items: center;
    padding: 18px 24px;
    text-decoration: none;
    color: var(--text-primary);
    border-bottom: 1px solid var(--border-color);
    transition: all 0.3s ease;
}

.security-item:hover {
    background: linear-gradient(135deg, rgba(99,102,241,0.05), rgba(139,92,246,0.02));
    transform: translateX(4px);
    color: var(--text-primary);
}

.security-item:last-child {
    border-bottom: none;
}

.security-icon {
    width: 48px;
    height: 48px;
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 18px;
    margin-right: 16px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}

.security-content {
    flex: 1;
}

.security-title {
    font-weight: 700;
    font-size: 15px;
    margin-bottom: 4px;
}

.security-desc {
    font-size: 13px;
    color: var(--text-secondary);
}

.security-arrow {
    color: var(--gray-400);
    font-size: 14px;
    transition: transform 0.3s ease;
}

.security-item:hover .security-arrow {
    transform: translateX(4px);
    color: var(--primary);
}

/* Documentation Box */
.doc-box {
    display: flex;
    align-items: center;
    gap: 16px;
    padding: 20px;
    background: linear-gradient(135deg, rgba(239,68,68,0.1), rgba(239,68,68,0.02));
    border-radius: 18px;
    border: 1px solid rgba(239,68,68,0.15);
}

.doc-icon {
    width: 56px;
    height: 56px;
    background: linear-gradient(135deg, var(--danger), #dc2626);
    border-radius: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 24px;
}

.doc-content h5 {
    font-size: 16px;
    font-weight: 700;
    margin: 0 0 4px;
    color: var(--text-primary);
}

.doc-content p {
    font-size: 13px;
    color: var(--text-secondary);
    margin: 0;
}

/* Notification Settings */
.notification-setting {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 20px;
    background: linear-gradient(135deg, var(--gray-50), var(--gray-100));
    border-radius: 16px;
    margin-bottom: 12px;
    transition: all 0.3s ease;
    border: 1px solid transparent;
}

.notification-setting:hover {
    border-color: var(--primary);
    transform: translateX(4px);
}

.notification-info {
    display: flex;
    align-items: center;
    gap: 14px;
}

.notification-icon {
    width: 46px;
    height: 46px;
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 18px;
}

.notification-info .fw-bold {
    font-size: 15px;
    margin-bottom: 4px;
}

.notification-info small {
    font-size: 13px;
}

/* Custom Switch */
.switch-input {
    width: 52px;
    height: 28px;
    appearance: none;
    background: var(--gray-300);
    border-radius: 14px;
    position: relative;
    cursor: pointer;
    transition: all 0.3s ease;
}

.switch-input::before {
    content: '';
    position: absolute;
    top: 3px;
    left: 3px;
    width: 22px;
    height: 22px;
    background: white;
    border-radius: 50%;
    transition: all 0.3s ease;
    box-shadow: 0 2px 4px rgba(0,0,0,0.2);
}

.switch-input:checked {
    background: linear-gradient(135deg, var(--primary), var(--purple));
}

.switch-input:checked::before {
    transform: translateX(24px);
}

/* Modal Enhancements */
.modal-content {
    border: none;
    box-shadow: 0 25px 50px rgba(0,0,0,0.25);
}
</style>
