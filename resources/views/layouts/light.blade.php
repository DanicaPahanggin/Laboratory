@extends('layouts.admin')

@section('title', 'Light Sidenav')

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">Light Sidenav</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="#">Layouts</a></li>
        <li class="breadcrumb-item active">Light Sidenav</li>
    </ol>
    
    <div class="card mb-4">
        <div class="card-body">
            <p class="mb-0">
                This page demonstrates the light sidenav variation. The sidebar uses a lighter color scheme 
                while maintaining all functionality.
            </p>
        </div>
    </div>
    
    <div class="row">
        <div class="col-xl-6">
            <div class="card mb-4">
                <div class="card-header">
                    <i class="fas fa-sun me-1"></i>
                    Light Theme Benefits
                </div>
                <div class="card-body">
                    <p>The light sidenav provides a cleaner, more modern appearance that works well with 
                    content-heavy applications.</p>
                    
                    <h5>Advantages:</h5>
                    <ul>
                        <li>Fresher, more contemporary look</li>
                        <li>Better contrast for text readability</li>
                        <li>Works well with light-themed content</li>
                        <li>Popular choice for modern web applications</li>
                    </ul>
                </div>
            </div>
        </div>
        
        <div class="col-xl-6">
            <div class="card mb-4">
                <div class="card-header">
                    <i class="fas fa-palette me-1"></i>
                    Customization Options
                </div>
                <div class="card-body">
                    <p>This layout can be easily customized with different color schemes and branding elements:</p>
                    
                    <ul>
                        <li>Custom background colors</li>
                        <li>Brand-specific accent colors</li>
                        <li>Different typography choices</li>
                        <li>Logo and branding integration</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row">
        <div class="col-xl-4">
            <div class="card bg-primary text-white mb-4">
                <div class="card-body">Primary Card</div>
                <div class="card-footer d-flex align-items-center justify-content-between">
                    <a class="small text-white stretched-link" href="#">View Details</a>
                    <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                </div>
            </div>
        </div>
        <div class="col-xl-4">
            <div class="card bg-warning text-white mb-4">
                <div class="card-body">Warning Card</div>
                <div class="card-footer d-flex align-items-center justify-content-between">
                    <a class="small text-white stretched-link" href="#">View Details</a>
                    <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                </div>
            </div>
        </div>
        <div class="col-xl-4">
            <div class="card bg-success text-white mb-4">
                <div class="card-body">Success Card</div>
                <div class="card-footer d-flex align-items-center justify-content-between">
                    <a class="small text-white stretched-link" href="#">View Details</a>
                    <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="card">
        <div class="card-header">
            <i class="fas fa-project-diagram me-1"></i>
            Layout Comparison
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-lg-6">
                    <h5>Light Sidenav</h5>
                    <ul>
                        <li>Light background colors</li>
                        <li>Dark text for better readability</li>
                        <li>Modern, clean appearance</li>
                        <li>Good for professional applications</li>
                    </ul>
                </div>
                <div class="col-lg-6">
                    <h5>Dark Sidenav (Default)</h5>
                    <ul>
                        <li>Dark background colors</li>
                        <li>Light text elements</li>
                        <li>Traditional admin panel look</li>
                        <li>Good for content-focused applications</li>
                    </ul>
                </div>
            </div>
            
            <div class="alert alert-warning mt-4">
                <i class="fas fa-exclamation-triangle me-2"></i>
                <strong>Note:</strong> This demo shows the light theme concept. Actual implementation would 
                require CSS modifications to the sidebar styling.
            </div>
        </div>
    </div>
</div>
@endsection