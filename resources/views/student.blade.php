@extends('layouts.app')

@section('content')
<!-- Welcome Banner -->
<div style="background: linear-gradient(135deg, #ff6b6b, #ff8e8e); color: white; padding: 30px; border-radius: 15px; margin-bottom: 25px;">
    <h2 style="margin: 0 0 10px 0;">Welcome back, {{ $name }}! 👋</h2>
    <p style="margin: 0;">Here's your academic overview for this semester</p>
</div>

<!-- Stats Cards -->
<div style="display: flex; gap: 20px; margin-bottom: 30px; flex-wrap: wrap;">
    <div style="flex: 1; background: white; padding: 20px; border-radius: 15px; text-align: center;">
        <div style="font-size: 30px;">📚</div>
        <div style="font-size: 24px; font-weight: bold;">{{ count($subjects) }}</div>
        <div style="color: #666;">Enrolled Subjects</div>
    </div>
    <div style="flex: 1; background: white; padding: 20px; border-radius: 15px; text-align: center;">
        <div style="font-size: 30px;">🎓</div>
        <div style="font-size: 24px; font-weight: bold;">{{ $course }}</div>
        <div style="color: #666;">Course</div>
    </div>
    <div style="flex: 1; background: white; padding: 20px; border-radius: 15px; text-align: center;">
        <div style="font-size: 30px;">📅</div>
        <div style="font-size: 24px; font-weight: bold;">2024-2025</div>
        <div style="color: #666;">Academic Year</div>
    </div>
</div>

<!-- Student Info -->
<div style="background: white; border-radius: 15px; padding: 25px; margin-bottom: 30px;">
    <h3 style="margin-top: 0; border-bottom: 2px solid #ff6b6b; padding-bottom: 10px;">Student Information</h3>
    <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 15px; margin-top: 20px;">
        <div><strong>Full Name:</strong> {{ $name }}</div>
        <div><strong>Course:</strong> {{ $course }}</div>
        <div><strong>Student ID:</strong> SID-12345</div>
        <div><strong>Year Level:</strong> 3rd Year</div>
        <div><strong>Semester:</strong> 1st Semester</div>
        <div><strong>Status:</strong> <span style="color: #28a745;">Active</span></div>
    </div>
</div>

<!-- Subjects -->
<div style="background: white; border-radius: 15px; padding: 25px; margin-bottom: 30px;">
    <h3 style="margin-top: 0; border-bottom: 2px solid #ff6b6b; padding-bottom: 10px;">Enrolled Subjects</h3>
    
    @if($isEnrolled)
        <ul style="margin-top: 15px; margin-left: 20px;">
            @foreach($subjects as $subject)
                <li style="margin: 10px 0;">{{ $subject }}</li>
            @endforeach
        </ul>
        <div style="background: #fff0f0; padding: 15px; border-radius: 10px; margin-top: 20px;">
            <strong>Total Units:</strong> 15 units
        </div>
    @else
        <div style="background: #ffe0e0; padding: 15px; border-radius: 10px; color: #c0392b;">
            You are not currently enrolled.
        </div>
    @endif
</div>

<!-- School -->
<div style="background: linear-gradient(135deg, #ff6b6b, #ff8e8e); color: white; border-radius: 15px; padding: 20px; text-align: center;">
    <p style="margin: 0;">{{ $school }}</p>
</div>
@endsection