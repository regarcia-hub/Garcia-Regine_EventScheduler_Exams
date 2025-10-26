<!DOCTYPE html>
<html>
<head>
    <title>Event Scheduler</title>
    <style>
        body {
            font-family: 'Georgia', serif;
            margin: 0;
            padding: 0;
            height: 100vh;
            width: 100%;
            background: linear-gradient(135deg, #7b44a1ff, #b777f2ff); /* purple gradient */
            color: #f5f5f5; /* white text */
        }

        .container {
            width: 100%;
            height: 100%;
            margin: 0;
            padding: 30px 40px;
            background-color: rgba(0, 0, 0, 0.5); /* semi-transparent overlay */
            box-sizing: border-box;
            display: flex;
            flex-direction: column;
        }

        h1, h2, h3 {
            color: #ffffff; /* pure white headings */
        }

        input, select, textarea {
            padding: 10px;
            border-radius: 8px;
            border: 1px solid #ccc;
            width: 100%;
            font-size: 16px;
            margin-top: 10px;
            color: #000; /* black text inside input fields */
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background-color: rgba(255, 255, 255, 0.1);
        }

        th, td {
            padding: 14px;
            text-align: left;
        }

        th {
            background-color: #8a2be2; /* deep purple header */
            color: #fff;
        }

        tr:hover {
            background-color: rgba(255, 255, 255, 0.15);
        }

        td:last-child {
            display: flex;
            gap: 8px;
        }

        .btn {
            font-size: 14px;
            padding: 10px 16px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
            text-decoration: none;
            transition: all 0.2s;
            color: #000000ff; /* always white text */
        }

        .btn-green {
            background-color: #32cd32;
        }

        .btn-green:hover {
            background-color: #228b22;
        }

        .btn-blue {
            background-color: #1e90ff;
        }

        .btn-blue:hover {
            background-color: #104e8b;
        }

        .btn-purple {
            background-color: #6a0dad;
        }

        .btn-purple:hover {
            background-color: #4b0082;
        }

        .btn-red {
            background-color: #e63946;
        }

        .btn-red:hover {
            background-color: #b22222;
        }

        .stats-card {
            text-align: center;
            padding: 20px;
            border-radius: 12px;
            background-color: rgba(255, 255, 255, 0.1);
            margin-bottom: 20px;
        }

        .stats-card h1 {
            font-size: 48px;
            color: #ffffff;
        }

        @media (max-width: 768px) {
            .container {
                padding: 20px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        @if(session('success'))
            <div class="stats-card">
                {{ session('success') }}
            </div>
        @endif

        {{-- Page-specific content --}}
        @yield('content')
    </div>
</body>
</html>
