@extends('layouts.main')

@section('title', 'Settings')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Settings ⚙️</h1>
        <p class="page-subtitle">Manage your application preferences</p>
    </div>
</div>

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show" role="alert" style="border-radius: 14px;">
    <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

@if(session('error'))
<div class="alert alert-danger alert-dismissible fade show" role="alert" style="border-radius: 14px;">
    <i class="fas fa-exclamation-circle me-2"></i> {{ session('error') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

<div class="row g-4">
    <div class="col-lg-3">
        <div class="settings-nav-card animate-fade-in">
            <div class="nav flex-column nav-pills">
                <a href="#appearance" class="nav-link active" data-bs-toggle="pill">
                    <div class="nav-icon" style="background: linear-gradient(135deg, var(--purple), #7c3aed);">
                        <i class="fas fa-palette"></i>
                    </div>
                    <span>Appearance</span>
                </a>
                <a href="#general" class="nav-link" data-bs-toggle="pill">
                    <div class="nav-icon" style="background: linear-gradient(135deg, var(--primary), var(--primary-dark));">
                        <i class="fas fa-cog"></i>
                    </div>
                    <span>General</span>
                </a>
                <a href="#notifications" class="nav-link" data-bs-toggle="pill">
                    <div class="nav-icon" style="background: linear-gradient(135deg, var(--warning), #d97706);">
                        <i class="fas fa-bell"></i>
                    </div>
                    <span>Notifications</span>
                </a>
                <a href="#security" class="nav-link" data-bs-toggle="pill">
                    <div class="nav-icon" style="background: linear-gradient(135deg, var(--success), #059669);">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <span>Security</span>
                </a>
                <a href="#backup" class="nav-link" data-bs-toggle="pill">
                    <div class="nav-icon" style="background: linear-gradient(135deg, var(--info), #0891b2);">
                        <i class="fas fa-database"></i>
                    </div>
                    <span>Backup</span>
                </a>
            </div>
        </div>
    </div>
    
    <div class="col-lg-9">
        <div class="tab-content">
            <!-- Appearance Settings -->
            <div class="tab-pane fade show active" id="appearance">
                <form action="{{ route('settings.appearance') }}" method="POST">
                    @csrf
                    <div class="settings-card animate-fade-in">
                        <div class="card-header" style="background: linear-gradient(135deg, #f8fafc, #e2e8f0); padding: 24px;">
                            <span><i class="fas fa-palette" style="color: var(--purple);"></i> Appearance Settings</span>
                        </div>
                        <div class="card-body" style="padding: 28px;">
                            <div class="settings-section">
                                <h5 class="settings-section-title"><i class="fas fa-sun me-2"></i>Theme</h5>
                                <div class="row g-4">
                                    <div class="col-md-6">
                                        <div class="theme-option {{ $settings['appearance']['theme']->value ?? 'light' === 'light' ? 'active' : '' }}" id="lightModeOption" onclick="setTheme('light')">
                                            <div class="theme-preview-box" style="background: linear-gradient(135deg, #f8fafc, #e2e8f0);">
                                                <i class="fas fa-sun" style="color: #f59e0b;"></i>
                                            </div>
                                            <div class="theme-info">
                                                <div class="fw-bold">Light Mode</div>
                                                <small class="text-muted">Classic light theme</small>
                                            </div>
                                            <div class="theme-check" id="lightModeCheck">
                                                <i class="fas fa-check"></i>
                                            </div>
                                        </div>
                                        <input type="hidden" name="theme" id="themeInput" value="{{ $settings['appearance']['theme']->value ?? 'light' }}">
                                    </div>
                                    <div class="col-md-6">
                                        <div class="theme-option {{ ($settings['appearance']['theme']->value ?? '') === 'dark' ? 'active' : '' }}" id="darkModeOption" onclick="setTheme('dark')">
                                            <div class="theme-preview-box" style="background: linear-gradient(135deg, #0f172a, #1e293b);">
                                                <i class="fas fa-moon" style="color: #a78bfa;"></i>
                                            </div>
                                            <div class="theme-info">
                                                <div class="fw-bold">Dark Mode</div>
                                                <small class="text-muted">Easy on the eyes</small>
                                            </div>
                                            <div class="theme-check" id="darkModeCheck" style="{{ ($settings['appearance']['theme']->value ?? '') === 'dark' ? '' : 'display: none;' }}">
                                                <i class="fas fa-check"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <hr class="my-5" style="border-top: 2px dashed var(--border-color);">
                            
                            <div class="settings-section">
                                <h5 class="settings-section-title"><i class="fas fa-columns me-2"></i>Sidebar Options</h5>
                                <div class="row g-4">
                                    <div class="col-md-6">
                                        <div class="setting-toggle-item">
                                            <div class="setting-toggle-info">
                                                <i class="fas fa-compress-alt" style="color: var(--primary);"></i>
                                                <div>
                                                    <div class="fw-bold">Compact Mode</div>
                                                    <small class="text-muted">Use smaller sidebar icons</small>
                                                </div>
                                            </div>
                                            <input type="checkbox" class="toggle-input" name="compact_mode" value="1" {{ ($settings['appearance']['compact_mode']->value ?? '') === '1' ? 'checked' : '' }}>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="setting-toggle-item">
                                            <div class="setting-toggle-info">
                                                <i class="fas fa-chevron-left" style="color: var(--purple);"></i>
                                                <div>
                                                    <div class="fw-bold">Collapsed by Default</div>
                                                    <small class="text-muted">Start with sidebar collapsed</small>
                                                </div>
                                            </div>
                                            <input type="checkbox" class="toggle-input" name="collapsed_sidebar" value="1" {{ ($settings['appearance']['collapsed_sidebar']->value ?? '') === '1' ? 'checked' : '' }}>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <hr class="my-5" style="border-top: 2px dashed var(--border-color);">
                            
                            <div class="settings-section">
                                <h5 class="settings-section-title"><i class="fas fa-palette me-2"></i>Accent Color</h5>
                                <div class="color-options">
                                    <div class="color-option" data-color="#6366f1" style="background: #6366f1;"></div>
                                    <div class="color-option" data-color="#8b5cf6" style="background: #8b5cf6;"></div>
                                    <div class="color-option" data-color="#ec4899" style="background: #ec4899;"></div>
                                    <div class="color-option" data-color="#10b981" style="background: #10b981;"></div>
                                    <div class="color-option" data-color="#f59e0b" style="background: #f59e0b;"></div>
                                    <div class="color-option" data-color="#ef4444" style="background: #ef4444;"></div>
                                    <div class="color-option" data-color="#06b6d4" style="background: #06b6d4;"></div>
                                    <div class="color-option" data-color="#84cc16" style="background: #84cc16;"></div>
                                </div>
                                <input type="hidden" name="accent_color" id="accentColorInput" value="{{ $settings['appearance']['accent_color']->value ?? '#6366f1' }}">
                            </div>
                            
                            <hr class="my-5" style="border-top: 2px dashed var(--border-color);">
                            
                            <button type="submit" class="btn btn-primary" style="border-radius: 14px; padding: 14px 28px;">
                                <i class="fas fa-save me-2"></i> Save Appearance
                            </button>
                        </div>
                    </div>
                </form>
            </div>
            
            <!-- General Settings -->
            <div class="tab-pane fade" id="general">
                <form action="{{ route('settings.general') }}" method="POST">
                    @csrf
                    <div class="settings-card animate-fade-in">
                        <div class="card-header" style="background: linear-gradient(135deg, #f8fafc, #e2e8f0); padding: 24px;">
                            <span><i class="fas fa-cog" style="color: var(--primary);"></i> General Settings</span>
                        </div>
                        <div class="card-body" style="padding: 28px;">
                            <div class="row g-4">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label"><i class="fas fa-store me-2" style="color: var(--primary);"></i>Store Name <span class="text-danger">*</span></label>
                                        <input type="text" name="store_name" class="form-control" value="{{ $settings['general']['store_name']->value ?? 'POS Store' }}" required style="border-radius: 14px; padding: 16px;">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label"><i class="fas fa-envelope me-2" style="color: var(--primary);"></i>Store Email <span class="text-danger">*</span></label>
                                        <input type="email" name="store_email" class="form-control" value="{{ $settings['general']['store_email']->value ?? 'store@pos.com' }}" required style="border-radius: 14px; padding: 16px;">
                                    </div>
                                </div>
                            </div>
                            <div class="row g-4 mt-2">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label"><i class="fas fa-phone me-2" style="color: var(--success);"></i>Store Phone</label>
                                        <input type="text" name="store_phone" class="form-control" value="{{ $settings['general']['store_phone']->value ?? '' }}" style="border-radius: 14px; padding: 16px;">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label"><i class="fas fa-coins me-2" style="color: var(--warning);"></i>Currency <span class="text-danger">*</span></label>
                                        <select name="currency" class="form-select" required style="border-radius: 14px; padding: 16px;">
                                            <option value="USD" {{ ($settings['general']['currency']->value ?? '') === 'USD' ? 'selected' : '' }}>USD - US Dollar</option>
                                            <option value="EUR" {{ ($settings['general']['currency']->value ?? '') === 'EUR' ? 'selected' : '' }}>EUR - Euro</option>
                                            <option value="GBP" {{ ($settings['general']['currency']->value ?? '') === 'GBP' ? 'selected' : '' }}>GBP - British Pound</option>
                                            <option value="KHR" {{ ($settings['general']['currency']->value ?? '') === 'KHR' ? 'selected' : '' }}>KHR - Cambodian Riel</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="row g-4 mt-2">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label"><i class="fas fa-globe me-2" style="color: var(--info);"></i>Timezone <span class="text-danger">*</span></label>
                                        <select name="timezone" class="form-select" required style="border-radius: 14px; padding: 16px;">
                                            <option value="Asia/Phnom_Penh" {{ ($settings['general']['timezone']->value ?? '') === 'Asia/Phnom_Penh' ? 'selected' : '' }}>Asia/Phnom Penh (Cambodia)</option>
                                            <option value="UTC" {{ ($settings['general']['timezone']->value ?? '') === 'UTC' ? 'selected' : '' }}>UTC</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label"><i class="fas fa-clock me-2" style="color: var(--purple);"></i>Auto-logout (minutes)</label>
                                        <input type="number" name="auto_logout" class="form-control" value="{{ $settings['general']['auto_logout']->value ?? '30' }}" min="5" max="120" style="border-radius: 14px; padding: 16px;">
                                    </div>
                                </div>
                            </div>
                            <div class="row g-4 mt-2">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label class="form-label"><i class="fas fa-map-marker-alt me-2" style="color: var(--danger);"></i>Store Address</label>
                                        <textarea name="store_address" class="form-control" rows="2" style="border-radius: 14px; padding: 16px;">{{ $settings['general']['store_address']->value ?? '' }}</textarea>
                                    </div>
                                </div>
                            </div>
                            
                            <hr class="my-5" style="border-top: 2px dashed var(--border-color);">
                            
                            <button type="submit" class="btn btn-primary" style="border-radius: 14px; padding: 14px 28px;">
                                <i class="fas fa-save me-2"></i> Save General Settings
                            </button>
                        </div>
                    </div>
                </form>
            </div>
            
            <!-- Notifications Settings -->
            <div class="tab-pane fade" id="notifications">
                <form action="{{ route('settings.notifications') }}" method="POST">
                    @csrf
                    <div class="settings-card animate-fade-in">
                        <div class="card-header" style="background: linear-gradient(135deg, #f8fafc, #e2e8f0); padding: 24px;">
                            <span><i class="fas fa-bell" style="color: var(--warning);"></i> Notification Settings</span>
                        </div>
                        <div class="card-body" style="padding: 28px;">
                            <div class="row g-4">
                                <div class="col-md-6">
                                    <div class="setting-toggle-item">
                                        <div class="setting-toggle-info">
                                            <i class="fas fa-desktop" style="color: var(--primary);"></i>
                                            <div>
                                                <div class="fw-bold">Browser Notifications</div>
                                                <small class="text-muted">Show desktop notifications</small>
                                            </div>
                                        </div>
                                        <input type="checkbox" class="toggle-input" name="browser_notifications" value="1" {{ ($settings['notifications']['browser_notifications']->value ?? '') === '1' ? 'checked' : '' }}>
                                    </div>
                                    <div class="setting-toggle-item">
                                        <div class="setting-toggle-info">
                                            <i class="fas fa-volume-up" style="color: var(--success);"></i>
                                            <div>
                                                <div class="fw-bold">Sound Effects</div>
                                                <small class="text-muted">Play sound on new orders</small>
                                            </div>
                                        </div>
                                        <input type="checkbox" class="toggle-input" name="sound_effects" value="1" {{ ($settings['notifications']['sound_effects']->value ?? '') === '1' ? 'checked' : '' }}>
                                    </div>
                                    <div class="setting-toggle-item">
                                        <div class="setting-toggle-info">
                                            <i class="fas fa-check-circle" style="color: var(--info);"></i>
                                            <div>
                                                <div class="fw-bold">Order Confirmation</div>
                                                <small class="text-muted">Show confirmation dialog</small>
                                            </div>
                                        </div>
                                        <input type="checkbox" class="toggle-input" name="order_confirmation" value="1" {{ ($settings['notifications']['order_confirmation']->value ?? '') === '1' ? 'checked' : '' }}>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="setting-toggle-item">
                                        <div class="setting-toggle-info">
                                            <i class="fas fa-exclamation-triangle" style="color: var(--danger);"></i>
                                            <div>
                                                <div class="fw-bold">Low Stock Alerts</div>
                                                <small class="text-muted">Alert when stock is low</small>
                                            </div>
                                        </div>
                                        <input type="checkbox" class="toggle-input" name="low_stock_alert" value="1" {{ ($settings['notifications']['low_stock_alert']->value ?? '') === '1' ? 'checked' : '' }}>
                                    </div>
                                    <div class="setting-toggle-item">
                                        <div class="setting-toggle-info">
                                            <i class="fas fa-chart-line" style="color: var(--purple);"></i>
                                            <div>
                                                <div class="fw-bold">Daily Summary</div>
                                                <small class="text-muted">Send daily sales summary</small>
                                            </div>
                                        </div>
                                        <input type="checkbox" class="toggle-input" name="daily_summary" value="1" {{ ($settings['notifications']['daily_summary']->value ?? '') === '1' ? 'checked' : '' }}>
                                    </div>
                                    <div class="setting-toggle-item">
                                        <div class="setting-toggle-info">
                                            <i class="fas fa-chart-bar" style="color: var(--warning);"></i>
                                            <div>
                                                <div class="fw-bold">Weekly Reports</div>
                                                <small class="text-muted">Send weekly analytics</small>
                                            </div>
                                        </div>
                                        <input type="checkbox" class="toggle-input" name="weekly_reports" value="1" {{ ($settings['notifications']['weekly_reports']->value ?? '') === '1' ? 'checked' : '' }}>
                                    </div>
                                </div>
                            </div>
                            
                            <hr class="my-5" style="border-top: 2px dashed var(--border-color);">
                            
                            <button type="submit" class="btn btn-primary" style="border-radius: 14px; padding: 14px 28px;">
                                <i class="fas fa-save me-2"></i> Save Notification Settings
                            </button>
                        </div>
                    </div>
                </form>
            </div>
            
            <!-- Security Settings -->
            <div class="tab-pane fade" id="security">
                <form action="{{ route('settings.security') }}" method="POST">
                    @csrf
                    <div class="settings-card animate-fade-in">
                        <div class="card-header" style="background: linear-gradient(135deg, #f8fafc, #e2e8f0); padding: 24px;">
                            <span><i class="fas fa-shield-alt" style="color: var(--success);"></i> Security Settings</span>
                        </div>
                        <div class="card-body" style="padding: 28px;">
                            <div class="row g-4">
                                <div class="col-md-6">
                                    <div class="setting-toggle-item">
                                        <div class="setting-toggle-info">
                                            <i class="fas fa-mobile-alt" style="color: var(--primary);"></i>
                                            <div>
                                                <div class="fw-bold">Two-Factor Authentication</div>
                                                <small class="text-muted">Add extra security layer</small>
                                            </div>
                                        </div>
                                        <input type="checkbox" class="toggle-input" name="two_factor_auth" value="1" {{ ($settings['security']['two_factor_auth']->value ?? '') === '1' ? 'checked' : '' }}>
                                    </div>
                                    <div class="setting-toggle-item">
                                        <div class="setting-toggle-info">
                                            <i class="fas fa-user-clock" style="color: var(--warning);"></i>
                                            <div>
                                                <div class="fw-bold">Login Alerts</div>
                                                <small class="text-muted">Email on new login</small>
                                            </div>
                                        </div>
                                        <input type="checkbox" class="toggle-input" name="login_alerts" value="1" {{ ($settings['security']['login_alerts']->value ?? '') === '1' ? 'checked' : '' }}>
                                    </div>
                                    <div class="setting-select-item">
                                        <div class="setting-toggle-info">
                                            <i class="fas fa-clock" style="color: var(--purple);"></i>
                                            <div>
                                                <div class="fw-bold">Session Timeout</div>
                                                <small class="text-muted">Auto logout after inactivity</small>
                                            </div>
                                        </div>
                                        <select name="session_timeout" class="form-select" style="width: 120px; border-radius: 14px; padding: 10px 14px;">
                                            <option value="15" {{ ($settings['security']['session_timeout']->value ?? '') === '15' ? 'selected' : '' }}>15 min</option>
                                            <option value="30" {{ ($settings['security']['session_timeout']->value ?? '') === '30' ? 'selected' : '' }}>30 min</option>
                                            <option value="60" {{ ($settings['security']['session_timeout']->value ?? '') === '60' ? 'selected' : '' }}>1 hour</option>
                                            <option value="0" {{ ($settings['security']['session_timeout']->value ?? '') === '0' ? 'selected' : '' }}>Never</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="password-card">
                                        <div class="password-card-icon">
                                            <i class="fas fa-key"></i>
                                        </div>
                                        <h5>Change Password</h5>
                                        <p>Update your account password</p>
                                        <a href="{{ route('profile') }}" class="btn btn-primary w-100" style="border-radius: 14px; padding: 14px;">
                                            <i class="fas fa-key me-2"></i> Change Password
                                        </a>
                                    </div>
                                </div>
                            </div>
                            
                            <hr class="my-5" style="border-top: 2px dashed var(--border-color);">
                            
                            <button type="submit" class="btn btn-primary" style="border-radius: 14px; padding: 14px 28px;">
                                <i class="fas fa-save me-2"></i> Save Security Settings
                            </button>
                        </div>
                    </div>
                </form>
            </div>
            
            <!-- Backup Settings -->
            <div class="tab-pane fade" id="backup">
                <div class="settings-card animate-fade-in">
                    <div class="card-header" style="background: linear-gradient(135deg, #f8fafc, #e2e8f0); padding: 24px;">
                        <span><i class="fas fa-database" style="color: var(--info);"></i> Backup & Restore</span>
                    </div>
                    <div class="card-body" style="padding: 28px;">
                        <div class="row g-4">
                            <div class="col-md-6">
                                <div class="backup-card">
                                    <div class="backup-icon" style="background: linear-gradient(135deg, var(--success), #059669);">
                                        <i class="fas fa-download"></i>
                                    </div>
                                    <h5>Create Backup</h5>
                                    <p>Download a complete backup of your database and files.</p>
                                    <form action="{{ route('settings.backup') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn btn-success" style="border-radius: 14px; padding: 12px 24px;">
                                            <i class="fas fa-download me-2"></i> Download Backup
                                        </button>
                                    </form>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="backup-card">
                                    <div class="backup-icon" style="background: linear-gradient(135deg, var(--warning), #d97706);">
                                        <i class="fas fa-upload"></i>
                                    </div>
                                    <h5>Restore Backup</h5>
                                    <p>Restore your system from a previous backup.</p>
                                    <button type="button" class="btn btn-warning" style="border-radius: 14px; padding: 12px 24px;" onclick="alert('Restore functionality will be available in a future update.')">
                                        <i class="fas fa-upload me-2"></i> Upload Backup
                                    </button>
                                </div>
                            </div>
                        </div>
                        
                        <hr class="my-5" style="border-top: 2px dashed var(--border-color);">
                        
                        <div class="info-card">
                            <div class="info-card-icon">
                                <i class="fas fa-info-circle"></i>
                            </div>
                            <div class="info-card-content">
                                <h5>Backup Information</h5>
                                <p>Backups include your database, uploaded files, and application settings. Store backups in a secure location.</p>
                                <small class="text-muted"><i class="fas fa-clock me-1"></i> Last backup: Never</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
function setTheme(theme) {
    const lightCheck = document.getElementById('lightModeCheck');
    const darkCheck = document.getElementById('darkModeCheck');
    const lightOption = document.getElementById('lightModeOption');
    const darkOption = document.getElementById('darkModeOption');
    const themeInput = document.getElementById('themeInput');
    const body = document.body;
    const darkToggle = document.getElementById('darkModeToggle');
    
    if (theme === 'dark') {
        body.setAttribute('data-theme', 'dark');
        localStorage.setItem('darkMode', 'true');
        lightCheck.style.display = 'none';
        darkCheck.style.display = 'flex';
        lightOption.classList.remove('active');
        darkOption.classList.add('active');
        themeInput.value = 'dark';
        if (darkToggle) darkToggle.innerHTML = '<i class="fas fa-sun"></i>';
    } else {
        body.removeAttribute('data-theme');
        localStorage.setItem('darkMode', 'false');
        lightCheck.style.display = 'flex';
        darkCheck.style.display = 'none';
        lightOption.classList.add('active');
        darkOption.classList.remove('active');
        themeInput.value = 'light';
        if (darkToggle) darkToggle.innerHTML = '<i class="fas fa-moon"></i>';
    }
}

document.querySelectorAll('.color-option').forEach(option => {
    option.addEventListener('click', function() {
        const color = this.getAttribute('data-color');
        document.getElementById('accentColorInput').value = color;
        
        document.querySelectorAll('.color-option').forEach(opt => {
            opt.style.transform = 'scale(1)';
            opt.style.boxShadow = 'none';
        });
        
        this.style.transform = 'scale(1.2)';
        this.style.boxShadow = '0 8px 24px rgba(0,0,0,0.3)';
    });
    
    const currentColor = document.getElementById('accentColorInput').value;
    if (option.getAttribute('data-color') === currentColor) {
        option.style.transform = 'scale(1.2)';
        option.style.boxShadow = '0 8px 24px rgba(0,0,0,0.3)';
    }
});
</script>
@endsection

<style>
.settings-nav-card {
    background: var(--bg-card);
    border-radius: 24px;
    padding: 20px;
    border: 1px solid var(--border-color);
    position: sticky;
    top: 100px;
}

.settings-nav-card .nav-link {
    display: flex;
    align-items: center;
    gap: 14px;
    padding: 16px;
    border-radius: 16px;
    color: var(--text-secondary);
    transition: all 0.3s ease;
    margin-bottom: 8px;
    border: none;
}

.settings-nav-card .nav-link:hover {
    background: linear-gradient(135deg, rgba(99,102,241,0.1), rgba(139,92,246,0.05));
    color: var(--text-primary);
}

.settings-nav-card .nav-link.active {
    background: linear-gradient(135deg, var(--primary), var(--purple));
    color: white;
    box-shadow: 0 8px 20px rgba(99, 102, 241, 0.3);
}

.settings-nav-card .nav-icon {
    width: 42px;
    height: 42px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 16px;
}

.settings-card {
    border-radius: 24px;
    overflow: hidden;
    border: 1px solid var(--border-color);
}

.settings-section {
    margin-bottom: 8px;
}

.settings-section-title {
    font-size: 16px;
    font-weight: 700;
    color: var(--text-primary);
    margin-bottom: 20px;
    padding-bottom: 12px;
    border-bottom: 2px solid var(--border-color);
}

.theme-option {
    display: flex;
    align-items: center;
    gap: 16px;
    padding: 20px;
    background: linear-gradient(135deg, var(--gray-50), var(--gray-100));
    border: 2px solid var(--border-color);
    border-radius: 20px;
    cursor: pointer;
    transition: all 0.3s ease;
}

.theme-option:hover {
    border-color: var(--primary);
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.1);
}

.theme-option.active {
    border-color: var(--primary);
    background: linear-gradient(135deg, rgba(99,102,241,0.1), rgba(139,92,246,0.05));
}

.theme-preview-box {
    width: 60px;
    height: 60px;
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
}

.theme-info {
    flex: 1;
}

.theme-check {
    width: 32px;
    height: 32px;
    border-radius: 50%;
    background: linear-gradient(135deg, var(--primary), var(--purple));
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    transform: scale(0);
    transition: all 0.3s ease;
}

.theme-option.active .theme-check {
    opacity: 1;
    transform: scale(1);
}

.setting-toggle-item {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 20px;
    background: linear-gradient(135deg, var(--gray-50), var(--gray-100));
    border-radius: 16px;
    margin-bottom: 12px;
    transition: all 0.3s ease;
}

.setting-toggle-item:hover {
    transform: translateX(4px);
}

.setting-toggle-info {
    display: flex;
    align-items: center;
    gap: 14px;
}

.setting-toggle-info i {
    width: 40px;
    height: 40px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: rgba(255,255,255,0.5);
    font-size: 16px;
}

.setting-toggle-info .fw-bold {
    font-size: 15px;
    margin-bottom: 2px;
}

.setting-toggle-info small {
    font-size: 13px;
}

.setting-select-item {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 20px;
    background: linear-gradient(135deg, var(--gray-50), var(--gray-100));
    border-radius: 16px;
    margin-bottom: 12px;
}

.toggle-input {
    width: 52px;
    height: 28px;
    appearance: none;
    background: var(--gray-300);
    border-radius: 14px;
    position: relative;
    cursor: pointer;
    transition: all 0.3s ease;
}

.toggle-input::before {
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

.toggle-input:checked {
    background: linear-gradient(135deg, var(--primary), var(--purple));
}

.toggle-input:checked::before {
    transform: translateX(24px);
}

.color-options {
    display: flex;
    gap: 16px;
    flex-wrap: wrap;
}

.color-option {
    width: 50px;
    height: 50px;
    border-radius: 16px;
    cursor: pointer;
    transition: all 0.3s ease;
    border: 3px solid transparent;
}

.color-option:hover {
    transform: scale(1.1) rotate(5deg);
}

.password-card {
    background: linear-gradient(135deg, rgba(99,102,241,0.1), rgba(139,92,246,0.05));
    border: 2px solid rgba(99,102,241,0.2);
    border-radius: 20px;
    padding: 28px;
    text-align: center;
}

.password-card-icon {
    width: 64px;
    height: 64px;
    background: linear-gradient(135deg, var(--primary), var(--purple));
    border-radius: 18px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 24px;
    margin: 0 auto 16px;
    box-shadow: 0 8px 20px rgba(99,102,241,0.3);
}

.password-card h5 {
    font-size: 18px;
    font-weight: 700;
    margin-bottom: 8px;
}

.password-card p {
    font-size: 14px;
    color: var(--text-secondary);
    margin-bottom: 20px;
}

.backup-card {
    background: linear-gradient(135deg, var(--gray-50), var(--gray-100));
    border-radius: 20px;
    padding: 28px;
    text-align: center;
    height: 100%;
    border: 2px solid var(--border-color);
    transition: all 0.3s ease;
}

.backup-card:hover {
    border-color: var(--primary);
    transform: translateY(-4px);
    box-shadow: 0 12px 28px rgba(0,0,0,0.1);
}

.backup-icon {
    width: 64px;
    height: 64px;
    border-radius: 18px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 24px;
    margin: 0 auto 16px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.15);
}

.backup-card h5 {
    font-size: 18px;
    font-weight: 700;
    margin-bottom: 8px;
}

.backup-card p {
    font-size: 14px;
    color: var(--text-secondary);
    margin-bottom: 20px;
}

.info-card {
    display: flex;
    gap: 20px;
    padding: 24px;
    background: linear-gradient(135deg, rgba(6,182,212,0.1), rgba(6,182,212,0.02));
    border: 2px solid rgba(6,182,212,0.2);
    border-radius: 20px;
}

.info-card-icon {
    width: 50px;
    height: 50px;
    background: linear-gradient(135deg, var(--info), #0891b2);
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 20px;
    flex-shrink: 0;
}

.info-card-content h5 {
    font-size: 16px;
    font-weight: 700;
    margin-bottom: 8px;
}

.info-card-content p {
    font-size: 14px;
    color: var(--text-secondary);
    margin-bottom: 8px;
}
</style>
