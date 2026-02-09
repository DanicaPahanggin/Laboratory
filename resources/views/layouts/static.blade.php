@extends('layouts.admin')

@section('title', 'Static Navigation')

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">Static Navigation</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="#">Layouts</a></li>
        <li class="breadcrumb-item active">Static Navigation</li>
    </ol>
    
    <div class="card mb-4">
        <div class="card-body">
            <p class="mb-0">
                This page demonstrates a static navigation layout. The navigation menu remains visible at all times, 
                and the main content area adjusts accordingly.
            </p>
        </div>
    </div>
    
    <div class="row">
        <div class="col-xl-6">
            <div class="card mb-4">
                <div class="card-header">
                    <i class="fas fa-chart-area me-1"></i>
                    Static Navigation Example
                </div>
                <div class="card-body">
                    <p>In this layout, the sidebar navigation stays fixed in place and doesn't collapse. 
                    This is useful for applications where users need constant access to navigation options.</p>
                    
                    <h5>Key Features:</h5>
                    <ul>
                        <li>Fixed sidebar navigation</li>
                        <li>Consistent layout across all pages</li>
                        <li>No toggle functionality needed</li>
                        <li>Ideal for content-heavy applications</li>
                    </ul>
                </div>
            </div>
        </div>
        
        <div class="col-xl-6">
            <div class="card mb-4">
                <div class="card-header">
                    <i class="fas fa-info-circle me-1"></i>
                    Implementation Details
                </div>
                <div class="card-body">
                    <p>This layout uses the standard SB Admin template structure with a fixed sidebar. 
                    The main differences from other layouts are:</p>
                    
                    <ul>
                        <li>CSS classes that prevent sidebar collapse</li>
                        <li>Fixed positioning for the navigation elements</li>
                        <li>Adjusted content margins to accommodate the fixed sidebar</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    
    <div class="card">
        <div class="card-header">
            <i class="fas fa-code me-1"></i>
            Sample Content
        </div>
        <div class="card-body">
            <p>This is sample content to demonstrate how the static navigation layout handles various content types. 
            You can add forms, tables, charts, or any other components here.</p>
            
            <div class="alert alert-info">
                <i class="fas fa-lightbulb me-2"></i>
                Notice how the sidebar remains visible and accessible while you scroll through this content.
            </div>
            
            <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nullam in dui mauris. Vivamus hendrerit arcu sed erat molestie vehicula. Sed auctor neque eu tellus rhoncus ut eleifend nibh porttitor. Ut in nulla enim. Phasellus molestie magna non est bibendum non venenatis nisl tempor. Suspendisse dictum feugiat nisl ut dapibus.</p>
        </div>
    </div>
</div>
@endsection