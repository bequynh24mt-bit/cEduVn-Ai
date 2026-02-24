@extends('admin.layout')

@section('content')
    <style>
        /* ============================================
               USER MANAGEMENT — Dashboard-matched Styles
               ============================================ */

        /* Page Header */
        .page-header-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
            margin-bottom: 1.5rem;
        }

        .page-header-row h1 {
            font-size: 1.65rem;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 0.25rem;
        }

        .page-header-row .subtitle {
            font-size: 0.875rem;
            color: var(--text-muted);
            margin: 0;
        }

        /* Add User Button — Gradient Primary */
        .btn-add-user {
            background: var(--gradient-primary);
            border: none;
            color: #fff;
            padding: 0.6rem 1.5rem;
            border-radius: 12px;
            font-weight: 600;
            font-size: 0.9rem;
            box-shadow: 0 4px 14px var(--primary-glow);
            transition: all 0.35s var(--transition-smooth);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-add-user:hover {
            transform: translateY(-3px) scale(1.02);
            box-shadow: 0 8px 25px var(--primary-glow), 0 0 30px rgba(79, 70, 229, 0.15);
            color: #fff;
        }

        .btn-add-user:active {
            transform: translateY(0) scale(0.98);
        }

        .btn-add-user i {
            transition: transform 0.3s var(--transition-smooth);
        }

        .btn-add-user:hover i {
            transform: rotate(90deg) scale(1.1);
        }

        /* Table Card */
        .table-card {
            background: var(--bg-card);
            border-radius: 16px;
            border: 1px solid var(--border-color);
            box-shadow: var(--shadow-sm);
            overflow: hidden;
            transition: all 0.35s var(--transition-smooth);
        }

        .table-card:hover {
            box-shadow: var(--shadow-lg), 0 0 20px rgba(79, 70, 229, 0.06);
            border-color: rgba(79, 70, 229, 0.12);
        }

        .table-card .card-header-custom {
            padding: 1rem 1.5rem;
            font-weight: 600;
            font-size: 0.95rem;
            color: var(--text-primary);
            border-bottom: 1px solid var(--border-color);
            background: transparent;
        }

        /* Search Input */
        .search-input-wrap .input-group-text {
            background: rgba(79, 70, 229, 0.06);
            border: 1px solid var(--border-color);
            border-right: none;
            border-radius: 10px 0 0 10px;
            color: var(--primary);
            transition: all 0.3s ease;
        }

        .search-input-wrap .form-control {
            border: 1px solid var(--border-color);
            border-left: none;
            border-radius: 0 10px 10px 0;
            font-size: 0.875rem;
            color: var(--text-primary);
            background: var(--bg-card);
            transition: all 0.3s var(--transition-smooth);
        }

        .search-input-wrap .form-control::placeholder {
            color: var(--text-muted);
        }

        .search-input-wrap .form-control:focus {
            outline: none;
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.12);
            border-color: var(--primary-light);
        }

        .search-input-wrap .form-control:focus+.input-group-text,
        .search-input-wrap:focus-within .input-group-text {
            border-color: var(--primary-light);
            background: rgba(79, 70, 229, 0.12);
            color: var(--primary-dark);
        }

        /* Table Styles */
        .table-modern th {
            font-weight: 600;
            font-size: 0.78rem;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.4px;
            padding: 0.9rem 1.25rem;
            border-bottom: 1px solid var(--border-color);
            background: rgba(79, 70, 229, 0.02);
        }

        .table-modern td {
            padding: 0.9rem 1.25rem;
            vertical-align: middle;
            color: var(--text-primary);
            border-bottom: 1px solid var(--border-color);
            font-size: 0.9rem;
            transition: background 0.2s ease;
        }

        .table-modern tbody tr {
            transition: all 0.25s var(--transition-smooth);
        }

        .table-modern tbody tr:hover {
            background: rgba(79, 70, 229, 0.04);
        }

        .table-modern tbody tr:hover td {
            color: var(--text-primary);
        }

        /* Role Badges */
        .badge-role-teacher {
            background: linear-gradient(135deg, rgba(6, 182, 212, 0.15) 0%, rgba(6, 182, 212, 0.08) 100%);
            color: #0891b2;
            font-weight: 600;
            font-size: 0.75rem;
            padding: 0.35rem 0.85rem;
            border-radius: 20px;
            border: 1px solid rgba(6, 182, 212, 0.2);
        }

        .badge-role-student {
            background: linear-gradient(135deg, rgba(79, 70, 229, 0.15) 0%, rgba(79, 70, 229, 0.08) 100%);
            color: var(--primary);
            font-weight: 600;
            font-size: 0.75rem;
            padding: 0.35rem 0.85rem;
            border-radius: 20px;
            border: 1px solid rgba(79, 70, 229, 0.2);
        }

        /* Action Buttons */
        .btn-edit {
            background: rgba(79, 70, 229, 0.08);
            color: var(--primary);
            border: 1px solid rgba(79, 70, 229, 0.15);
            padding: 0.35rem 0.9rem;
            border-radius: 8px;
            font-size: 0.8rem;
            font-weight: 600;
            transition: all 0.3s var(--transition-smooth);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
        }

        .btn-edit:hover {
            background: var(--gradient-primary);
            color: #fff;
            border-color: transparent;
            transform: translateY(-2px);
            box-shadow: 0 4px 14px var(--primary-glow);
        }

        .btn-edit:hover i {
            transform: scale(1.15);
        }

        .btn-edit i {
            transition: transform 0.25s var(--transition-smooth);
        }

        .btn-delete {
            background: rgba(239, 68, 68, 0.08);
            color: #dc2626;
            border: 1px solid rgba(239, 68, 68, 0.15);
            padding: 0.35rem 0.9rem;
            border-radius: 8px;
            font-size: 0.8rem;
            font-weight: 600;
            transition: all 0.3s var(--transition-smooth);
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
        }

        .btn-delete:hover {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
            color: #fff;
            border-color: transparent;
            transform: translateY(-2px);
            box-shadow: 0 4px 14px rgba(239, 68, 68, 0.35);
        }

        .btn-delete:hover i {
            transform: scale(1.15);
        }

        .btn-delete i {
            transition: transform 0.25s var(--transition-smooth);
        }

        /* Pagination */
        .pagination-wrap {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            padding: 1rem 1.5rem;
            border-top: 1px solid var(--border-color);
        }

        .pagination-info {
            font-size: 0.85rem;
            color: var(--text-muted);
        }

        .pagination .page-link {
            border: 1px solid var(--border-color);
            color: var(--text-secondary);
            border-radius: 8px;
            margin: 0 0.15rem;
            font-size: 0.85rem;
            transition: all 0.25s var(--transition-smooth);
        }

        .pagination .page-link:hover {
            background: rgba(79, 70, 229, 0.08);
            color: var(--primary);
            border-color: rgba(79, 70, 229, 0.2);
            transform: translateY(-1px);
        }

        .pagination .page-item.active .page-link {
            background: var(--gradient-primary);
            border-color: transparent;
            color: #fff;
            box-shadow: 0 2px 8px var(--primary-glow);
        }

        .pagination .page-item.disabled .page-link {
            opacity: 0.5;
        }

        /* Alert */
        .alert-custom {
            border-radius: 12px;
            border: none;
            border-left: 4px solid #10b981;
            background: rgba(16, 185, 129, 0.08);
            color: #065f46;
            font-weight: 500;
        }

        /* Empty State */
        .empty-row td {
            padding: 3rem 1rem !important;
            color: var(--text-muted);
        }

        @media (max-width: 768px) {
            .page-header-row {
                flex-direction: column;
                align-items: flex-start;
            }
        }
    </style>

    <div class="page-header-row reveal">
        <div>
            <h1>Quản lý người dùng</h1>
            <p class="subtitle">Chỉ hiển thị Teacher và Student — Chỉnh sửa, xóa, phong quyền</p>
        </div>
        <div>
            <a href="{{ route('admin.users.create') }}" class="btn-add-user">
                <i class="bi bi-plus-lg"></i> Thêm người dùng
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-custom alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="table-card reveal stagger-2">
        <div class="card-header-custom d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-2">
            <span>Danh sách người dùng (Teacher & Student)</span>
            <div class="search-input-wrap">
                <div class="input-group input-group-sm" style="max-width: 260px;">
                    <span class="input-group-text"><i class="bi bi-search"></i></span>
                    <input type="text" id="userSearchInput" class="form-control" placeholder="Tìm theo họ tên...">
                </div>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table table-modern mb-0">
                <thead>
                    <tr>
                        <th>STT</th>
                        <th>Họ tên</th>
                        <th>Tên đăng nhập</th>
                        <th>Lớp</th>
                        <th>Quyền</th>
                        <th>Thao tác</th>
                    </tr>
                </thead>
                <tbody id="userTableBody">
                    @forelse($users as $u)
                        <tr class="user-row">
                            <td>{{ ($users->currentPage() - 1) * $users->perPage() + $loop->iteration }}</td>
                            <td class="user-name fw-semibold">{{ $u->name }}</td>
                            <td><span class="text-muted">{{ $u->username }}</span></td>
                            <td>{{ $u->class ?? '—' }}</td>
                            <td>
                                @if(strtolower($u->role ?? '') === 'teacher')
                                    <span class="badge-role-teacher">Teacher</span>
                                @else
                                    <span class="badge-role-student">Student</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('admin.users.edit', $u->id) }}" class="btn-edit me-1">
                                    <i class="bi bi-pencil"></i> Sửa
                                </a>
                                <form action="{{ route('admin.users.destroy', $u->id) }}" method="POST" class="d-inline"
                                    onsubmit="return confirm('Bạn có chắc muốn xóa người dùng này?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-delete"><i class="bi bi-trash"></i> Xóa</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr class="empty-row">
                            <td colspan="6" class="text-center">
                                <i class="bi bi-people d-block mb-2" style="font-size:2rem; opacity:0.3;"></i>
                                Chưa có người dùng nào (teacher/student).
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @php
            $total = $users->total();
            $perPage = $users->perPage();
            $currentPage = $users->currentPage();
            $start = $total > 0 ? ($currentPage - 1) * $perPage + 1 : 0;
            $end = $total > 0 ? min($currentPage * $perPage, $total) : 0;
        @endphp
        <div class="pagination-wrap">
            <div class="pagination-info">
                Hiển thị {{ $start }}–{{ $end }} / {{ $total }} người dùng
            </div>
            @if($total > 15)
                <nav aria-label="Phân trang">
                    <ul class="pagination pagination-sm mb-0 justify-content-center">
                        <li class="page-item {{ $currentPage <= 1 ? 'disabled' : '' }}">
                            <a class="page-link" href="{{ $users->previousPageUrl() }}">Previous</a>
                        </li>
                        @for($i = 1; $i <= $users->lastPage(); $i++)
                            <li class="page-item {{ $i === $currentPage ? 'active' : '' }}">
                                <a class="page-link" href="{{ $users->url($i) }}">{{ $i }}</a>
                            </li>
                        @endfor
                        <li class="page-item {{ $currentPage >= $users->lastPage() ? 'disabled' : '' }}">
                            <a class="page-link" href="{{ $users->nextPageUrl() }}">Next</a>
                        </li>
                    </ul>
                </nav>
            @endif
        </div>
    </div>

    <script>
        (function () {
            const input = document.getElementById('userSearchInput');
            const rows = document.querySelectorAll('#userTableBody .user-row');

            if (!input) return;

            input.addEventListener('input', function () {
                const keyword = this.value.trim().toLowerCase();

                rows.forEach(function (row) {
                    const nameCell = row.querySelector('.user-name');
                    const nameText = (nameCell ? nameCell.textContent : '').trim().toLowerCase();

                    if (!keyword) {
                        row.classList.remove('d-none');
                    } else {
                        if (nameText.includes(keyword)) {
                            row.classList.remove('d-none');
                        } else {
                            row.classList.add('d-none');
                        }
                    }
                });
            });
        })();
    </script>
@endsection