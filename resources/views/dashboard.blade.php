@extends('layouts.app')

@section('content')

<div class="container mt-4">

    <div class="card bg-dark text-white shadow-lg border-0 mb-4">
        <div class="card-body">
            <h2 class="fw-bold">
                Dashboard Helpdesk System
            </h2>

            <p class="mb-0">
                Selamat Datang,
                <strong class="text-success">{{ Auth::user()->name }}</strong>
            </p>
        </div>
    </div>

    <div class="row">

        <div class="col-md-4 mb-4">
            <div class="card bg-success text-white shadow border-0">
                <div class="card-body text-center">

                    <h5>Total Category</h5>

                    <h1 class="display-5 fw-bold">
                        {{ $categories }}
                    </h1>

                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card bg-dark text-success shadow border-success border-2">
                <div class="card-body text-center">

                    <h5>Total Division</h5>

                    <h1 class="display-5 fw-bold">
                        {{ $divisions }}
                    </h1>

                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card bg-success text-white shadow border-0">
                <div class="card-body text-center">

                    <h5>Total Priority</h5>

                    <h1 class="display-5 fw-bold">
                        {{ $priorities }}
                    </h1>

                </div>
            </div>
        </div>

        <div class="col-md-6 mb-4">
            <div class="card bg-dark text-success shadow border-success border-2">
                <div class="card-body text-center">

                    <h5>Total Status</h5>

                    <h1 class="display-4 fw-bold">
                        {{ $statuses }}
                    </h1>

                </div>
            </div>
        </div>

        <div class="col-md-6 mb-4">
            <div class="card bg-success text-white shadow border-0">
                <div class="card-body text-center">

                    <h5>Total Ticket</h5>

                    <h1 class="display-4 fw-bold">
                        {{ $tickets }}
                    </h1>

                </div>
            </div>
        </div>

    </div>

    <div class="card bg-dark text-white shadow-lg border-success border-2">

        <div class="card-header bg-success text-white">
            <h4 class="mb-0">
                Informasi Sistem
            </h4>
        </div>

        <div class="card-body">

            <table class="table table-dark table-bordered text-center align-middle">

                <tr>
                    <th>Application</th>
                    <td>Helpdesk System</td>
                </tr>

                <tr>
                    <th>Framework</th>
                    <td>Laravel 12</td>
                </tr>

                <tr>
                    <th>Database</th>
                    <td>MySQL</td>
                </tr>

                <tr>
                    <th>Status</th>
                    <td>
                        <span class="badge bg-success">
                            Running
                        </span>
                    </td>
                </tr>

                <tr>
                    <th>User Login</th>
                    <td>{{ Auth::user()->name }}</td>
                </tr>

            </table>

        </div>

    </div>

</div>

@endsection