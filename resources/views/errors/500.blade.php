@extends('frontend.layouts.app')
@section('content')
    <style>
        .error-container {
            min-height: 80vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 60px 0;
        }

        .error-card {
            background: white;
            border-radius: 16px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
            padding: 40px;
            text-align: center;
            max-width: 600px;
            margin: 0 auto;
            position: relative;
            overflow: hidden;
        }

        .error-icon {
            font-size: 80px;
            color: #fd6e4b;
            margin-bottom: 20px;
        }

        .error-title {
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 15px;
            color: var(--dark);
        }

        .error-message {
            font-size: 18px;
            color: var(--gray);
            margin-bottom: 30px;
        }

        .svg-container img {
            max-width: 300px;
            height: auto;
        }

        .broken-image-container {
            margin: 30px 0;
            position: relative;
            display: inline-block;
        }

        .broken-image {
            width: 200px;
            height: 150px;
            border-radius: 12px;
            object-fit: cover;
            border: 2px dashed #fd6e4b;
            padding: 10px;
            opacity: 0.7;
        }

        .broken-icon {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            font-size: 40px;
            color: #fd6e4b;
        }

        .error-actions {
            margin-top: 30px;
        }

        .error-actions .btn {
            margin: 0 10px;
        }

        .technical-details {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 15px;
            margin-top: 25px;
            text-align: left;
            font-size: 14px;
            color: var(--gray);
        }
    </style>
    <div class="error-container" style="margin-top: 80px;">
        <div class="container">
            <div class="error-card">
                <div class="svg-container mb-4">
                    <img src="{{asset('assets/img/500.svg')}}" alt="500 Error" class="img-fluid" style="max-width: 300px;">
                </div>
                <h1 class="error-title">Something Went Wrong</h1>
                <p class="error-message">
                    We apologize, but we've encountered an unexpected issue.<br>
                    <strong>There is an issue at our end. Please wait while we work on resolving it.</strong>
                </p>



                <div class="technical-details">
                    <p><strong>Error Code:</strong> 500 - Internal Server Error</p>
                    <p><strong>What happened?</strong> Our servers encountered an unexpected condition that prevented
                        them from fulfilling your request.</p>
                    <p><strong>What can you do?</strong> Please try again in a few moments. If the problem persists,
                        contact our support team.</p>
                </div>
            </div>
        </div>
    </div>
@endSection
