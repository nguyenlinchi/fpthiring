@extends('admin.dashboard')

@section('title', 'Thống kê')
@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="text-primary">Xin chào, Quản trị viên!</h3>
            <h1 class="h2 mb-0">Tổng quan Dashboard</h1>
        </div>
        <div class="text-muted">
            <small>Cập nhật lúc: {{ now()->format('d/m/Y H:i') }}</small>
        </div>
    </div>

    <!-- Thống kê nhanh -->
    <div class="row g-3 mb-4">
        <div class="col-xl-3 col-md-6">
            <div class="stat-card bg-gradient-danger text-white p-4 rounded-3 shadow-sm">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-white-50 mb-1">TỔNG BÀI ĐĂNG</h6>
                        <h2 class="mb-0">{{ $postsCount ?? 0 }}</h2>
                        @if(isset($todayPosts) && $todayPosts > 0)
                        <small class="opacity-75">+{{ $todayPosts }} hôm nay</small>
                        @endif
                    </div>
                    <div class="icon-shape">
                        <i class="fas fa-file-alt fa-2x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-xl-3 col-md-6">
            <div class="stat-card bg-gradient-primary text-white p-4 rounded-3 shadow-sm">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-white-50 mb-1">HỒ SƠ ỨNG TUYỂN</h6>
                        <h2 class="mb-0">{{ $applicationsCount ?? 0 }}</h2>
                        @if(isset($todayApplications) && $todayApplications > 0)
                        <small class="opacity-75">+{{ $todayApplications }} hôm nay</small>
                        @endif
                    </div>
                    <div class="icon-shape">
                        <i class="fas fa-users fa-2x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-xl-3 col-md-6">
            <div class="stat-card bg-gradient-success text-white p-4 rounded-3 shadow-sm">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-white-50 mb-1">TIN TỨC</h6>
                        <h2 class="mb-0">{{ $newsCount ?? 0 }}</h2>
                        @if(isset($todayNews) && $todayNews > 0)
                        <small class="opacity-75">+{{ $todayNews }} hôm nay</small>
                        @endif
                    </div>
                    <div class="icon-shape">
                        <i class="fas fa-newspaper fa-2x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-xl-3 col-md-6">
            <div class="stat-card bg-gradient-warning text-white p-4 rounded-3 shadow-sm">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-white-50 mb-1">BÌNH LUẬN</h6>
                        <h2 class="mb-0">{{ $commentsCount ?? 0 }}</h2>
                        @if(isset($todayComments) && $todayComments > 0)
                        <small class="opacity-75">+{{ $todayComments }} hôm nay</small>
                        @endif
                    </div>
                    <div class="icon-shape">
                        <i class="fas fa-comments fa-2x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Biểu đồ -->
    <div class="row g-4">
        <!-- Biểu đồ đường - Thống kê bài đăng theo ngày -->
        <div class="col-xl-8">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white py-3 border-0">
                    <h5 class="mb-0 text-dark">
                        <i class="fas fa-chart-line text-primary me-2"></i>
                        Thống kê bài đăng - 7 ngày gần nhất
                    </h5>
                </div>
                <div class="card-body">
                    <canvas id="postTrendChart" height="280"></canvas>
                </div>
            </div>
        </div>

        <!-- Biểu đồ tròn - Phân loại -->
        <div class="col-xl-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white py-3 border-0">
                    <h5 class="mb-0 text-dark">
                        <i class="fas fa-chart-pie text-success me-2"></i>
                        Phân bố tổng quan
                    </h5>
                </div>
                <div class="card-body d-flex align-items-center justify-content-center">
                    <canvas id="distributionChart" height="250"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Hoạt động gần đây -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3 border-0">
                    <h5 class="mb-0 text-dark">
                        <i class="fas fa-history text-info me-2"></i>
                        Bài đăng gần đây
                    </h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-4">Tiêu đề</th>
                                    <th>Ngày đăng</th>
                                    <th>Trạng thái</th>
                                    <th class="pe-4">Thao tác</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if(isset($recentPosts) && $recentPosts->count() > 0)
                                    @foreach($recentPosts as $post)
                                    <tr>
                                        <td class="ps-4">
                                            <div>
                                                <strong class="d-block">{{ Str::limit($post->title, 60) }}</strong>
                                                <small class="text-muted">{{ Str::limit($post->description, 80) }}</small>
                                            </div>
                                        </td>
                                        <td>
                                            <small class="text-muted">{{ $post->created_at->format('d/m/Y') }}</small>
                                            <br>
                                            <small class="text-muted">{{ $post->created_at->format('H:i') }}</small>
                                        </td>
                                        <td>
                                            <span class="badge bg-{{ $post->status == 'active' ? 'success' : ($post->status == 'pending' ? 'warning' : 'secondary') }}">
                                                {{ $post->status ?? 'Active' }}
                                            </span>
                                        </td>
                                        <td class="pe-4">
                                            <div class="btn-group btn-group-sm">
                                                <button class="btn btn-outline-primary">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                                <button class="btn btn-outline-success">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                @else
                                    <tr>
                                        <td colspan="4" class="text-center text-muted py-5">
                                            <i class="fas fa-inbox fa-3x mb-3 opacity-25"></i>
                                            <p class="mb-0">Không có bài đăng nào</p>
                                        </td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.stat-card {
    transition: all 0.3s ease;
    border: none;
    min-height: 120px;
    display: flex;
    align-items: center;
}
.stat-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 30px rgba(0,0,0,0.15) !important;
}
.bg-gradient-danger {
    background: linear-gradient(135deg, #ff6b6b 0%, #ee5a52 100%);
}
.bg-gradient-primary {
    background: linear-gradient(135deg, #74b9ff 0%, #0984e3 100%);
}
.bg-gradient-success {
    background: linear-gradient(135deg, #55efc4 0%, #00b894 100%);
}
.bg-gradient-warning {
    background: linear-gradient(135deg, #ffeaa7 0%, #fdcb6e 100%);
}
.icon-shape {
    background: rgba(255,255,255,0.2);
    width: 60px;
    height: 60px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
}
.card {
    border-radius: 16px;
    overflow: hidden;
}
.table th {
    border-top: none;
    font-weight: 600;
    font-size: 0.875rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}
.table td {
    vertical-align: middle;
    border-color: #f1f3f4;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Biểu đồ đường - Thống kê bài đăng 7 ngày
    const postTrendCtx = document.getElementById('postTrendChart').getContext('2d');
    const postTrendChart = new Chart(postTrendCtx, {
        type: 'line',
        data: {
            labels: {!! json_encode($dateLabels ?? ['T2', 'T3', 'T4', 'T5', 'T6', 'T7', 'CN']) !!},
            datasets: [{
                label: 'Số bài đăng',
                data: {!! json_encode($postStats ?? [0, 0, 0, 0, 0, 0, 0]) !!},
                borderColor: '#74b9ff',
                backgroundColor: 'rgba(116, 185, 255, 0.1)',
                borderWidth: 3,
                fill: true,
                tension: 0.4,
                pointBackgroundColor: '#74b9ff',
                pointBorderColor: '#ffffff',
                pointBorderWidth: 3,
                pointRadius: 6,
                pointHoverRadius: 8
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: true,
                    position: 'top',
                    labels: {
                        color: '#2d3436',
                        font: {
                            size: 13,
                            weight: '600'
                        }
                    }
                },
                tooltip: {
                    backgroundColor: 'rgba(45, 52, 54, 0.95)',
                    titleColor: '#ffffff',
                    bodyColor: '#ffffff',
                    borderColor: '#74b9ff',
                    borderWidth: 2,
                    cornerRadius: 8,
                    callbacks: {
                        label: function(context) {
                            return `📊 ${context.parsed.y} bài đăng`;
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: {
                        color: 'rgba(0,0,0,0.05)',
                        drawBorder: false
                    },
                    ticks: {
                        stepSize: 1,
                        color: '#636e72',
                        callback: function(value) {
                            return value + ' bài';
                        }
                    }
                },
                x: {
                    grid: {
                        display: false
                    },
                    ticks: {
                        color: '#636e72'
                    }
                }
            }
        }
    });

    // Biểu đồ phân phối
    const distributionCtx = document.getElementById('distributionChart').getContext('2d');
    const distributionChart = new Chart(distributionCtx, {
        type: 'doughnut',
        data: {
            labels: ['Bài đăng', 'Hồ sơ', 'Tin tức', 'Bình luận'],
            datasets: [{
                data: [
                    {{ $postsCount ?? 0 }},
                    {{ $applicationsCount ?? 0 }},
                    {{ $newsCount ?? 0 }},
                    {{ $commentsCount ?? 0 }}
                ],
                backgroundColor: [
                    '#ff6b6b', '#74b9ff', '#55efc4', '#ffeaa7'
                ],
                borderColor: '#ffffff',
                borderWidth: 4,
                hoverOffset: 20
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '70%',
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        padding: 25,
                        usePointStyle: true,
                        pointStyle: 'circle',
                        font: {
                            size: 12,
                            weight: '500'
                        },
                        color: '#2d3436'
                    }
                },
                tooltip: {
                    backgroundColor: 'rgba(45, 52, 54, 0.95)',
                    titleColor: '#ffffff',
                    bodyColor: '#ffffff',
                    borderColor: '#ff6b6b',
                    borderWidth: 2,
                    cornerRadius: 8,
                    callbacks: {
                        label: function(context) {
                            const total = context.dataset.data.reduce((a, b) => a + b, 0);
                            const percentage = total > 0 ? Math.round((context.parsed / total) * 100) : 0;
                            return `${context.label}: ${context.parsed} (${percentage}%)`;
                        }
                    }
                }
            }
        }
    });
});
</script>
@endsection