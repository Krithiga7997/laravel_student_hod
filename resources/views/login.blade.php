@section('content')
<div class="container">
    <h2>Student Registration</h2>
    @if(session('message'))
        <div class="alert alert-info">{{ session('message') }}</div>
    @endif
    <form method="POST" action="{{ route('user.login') }}">
        @csrf
        <input type="text" name="name" placeholder="Name" required><br><br>
        <input type="email" name="email" placeholder="Email" required><br><br>
        <input type="password" name="password" placeholder="Password" required><br><br>
        <input type="text" name="department" placeholder="Department (e.g., CSE)" required><br><br>
        <select name="department" required>
            <option value="">Select Department</option>
            <option value="CSE">CSE</option>
            <option value="ECE">ECE</option>
        </select><br><br>
        <button type="submit">Register</button>
    </form>
</div>
@endsection