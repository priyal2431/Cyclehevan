@extends('Admin.master_nav')

@section('title', 'Customer Contacts')

@section('main_content')

<style>
    body {
        background-color: #f0f2f5;
        font-family: 'Segoe UI', sans-serif;
    }

    h2 {
        font-weight: 700;
        margin-top: 50px;
        text-align: center;
        color: #2c3e50;
    }

    .order-table {
        background-color: #fff;
        border-radius: 15px;
        overflow-x: auto;
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        margin-top: 40px;
    }

    .order-table table {
        width: 100%;
        min-width: 700px;
        border-collapse: collapse;
    }

    .order-table th, .order-table td {
        padding: 16px;
        text-align: center;
        font-size: 15px;
        border-bottom: 1px solid #e1e1e1;
    }

    .order-table th {
        background: #4e54c8;
        color: #fff;
        position: sticky;
        top: 0;
        font-weight: 600;
        z-index: 1;
    }

    .btn-sm {
        font-size: 0.75rem;
        padding: 4px 10px;
        margin-left: 5px;
    }

    @media (max-width: 768px) {
        .order-table table {
            min-width: 100%;
        }
    }
</style>

<h2>Customer Messages</h2>

@if(session('success'))
    <div class="alert alert-success mt-3">{{ session('success') }}</div>
@endif

<div class="order-table mt-3">
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Email</th>
                <th>Subject</th>
                <th>Message</th>
                <th>Date</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($contacts as $index => $contact)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $contact->name }}</td>
                    <td>{{ $contact->email }}</td>
                    <td>{{ $contact->subject }}</td>
                    <td>{{ $contact->message }}</td>
                    <td>{{ $contact->created_at->format('Y-m-d') }}</td>
                    <td>
                        <button class="btn btn-primary btn-sm" 
                            onclick="openReplyModal('{{ $contact->email }}','Re: {{ $contact->subject }}')">
                            Reply
                        </button>

                        <form action="{{ route('contact.delete', $contact->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center text-muted">No messages found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- Reply Modal -->
<div class="modal fade" id="replyModal" tabindex="-1">
    <div class="modal-dialog">
        <form class="modal-content" method="POST" action="{{ route('contact.reply') }}">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title">Reply to Message</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="email" id="replyEmail">
                <div class="mb-3">
                    <label class="form-label">Subject</label>
                    <input type="text" name="subject" id="replySubject" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Message</label>
                    <textarea name="message" class="form-control" rows="5" required></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary w-100">Send Reply</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openReplyModal(email, subject){
        document.getElementById('replyEmail').value = email;
        document.getElementById('replySubject').value = subject;
        new bootstrap.Modal(document.getElementById('replyModal')).show();
    }
</script>

@endsection
