<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>School Management System</title>

    @vite('resources/css/app.css')

    <style>

        /* Animated Logo Background */
.animated-logo {
    background: linear-gradient(
        270deg,
        #ff0080,
        #7928ca,
        #00c6ff,
        #00ff99
    );

    background-size: 600% 600%;
    animation: gradientAnimation 8s ease infinite;

    box-shadow: 0 0 25px rgba(255,255,255,0.2);
}

/* Smooth Gradient Movement */
@keyframes gradientAnimation {
    0% {
        background-position: 0% 50%;
    }

    50% {
        background-position: 100% 50%;
    }

    100% {
        background-position: 0% 50%;
    }
}
        /* Smooth Animations */
        * {
            transition: all 0.3s ease-in-out;
        }

        /* Sidebar Animation */
        aside {
            animation: slideIn 0.8s ease;
        }

        @keyframes slideIn {
            from {
                transform: translateX(-100%);
                opacity: 0;
            }

            to {
                transform: translateX(0);
                opacity: 1;
            }
        }

        /* Title Glow */
        .logo-title {
            text-shadow: 0 0 10px rgba(255, 255, 255, 0.5);
        }

        /* Navigation Hover */
        .nav-link {
            position: relative;
            overflow: hidden;
            border-radius: 10px;
        }

        .nav-link::before {
            content: "";
            position: absolute;
            left: -100%;
            top: 0;
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.2);
            transition: 0.4s;
        }

        .nav-link:hover::before {
            left: 0;
        }

        .nav-link:hover {
            padding-left: 20px;
            background: rgba(255, 255, 255, 0.15);
            color: #fff;
        }

        /* Main Content Animation */
        main {
            animation: fadeIn 1s ease;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Glass Effect */
        .glass {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
    </style>
</head>

<body class="bg-linear-to-r from-orange-500 via-pink-500 to-purple-600 flex min-h-screen">

    <!-- Sidebar -->
    <aside class="w-72 bg-linear-to-b from-blue-900 via-indigo-900 to-purple-900 text-white p-6 shadow-2xl">

<div class="flex justify-end mb-6">
    @auth
        <!-- User Info Box -->
        <div class="bg-linear-to-r from-indigo-500 via-purple-500 to-pink-500 
                    shadow-xl rounded-2xl p-5 border border-gray-200 w-full 
                    flex justify-between items-center text-white animate-fadeIn">
            <span class="font-semibold tracking-wide text-lg whitespace-nowrap">
                👤 {{ Auth::user()->name }}
            </span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" 
                        class="bg-red-600 hover:bg-red-700 text-white px-5 py-2 rounded-lg text-sm transition duration-300 ease-in-out">
                    Logout
                </button>
            </form>
        </div>
    @endauth
</div>






<!-- Logo / Title -->
<div class="text-center mb-10 animated-logo p-5 rounded-2xl">

    <h2 class="text-3xl font-extrabold logo-title tracking-wide text-white">
        🎓 School Management
    </h2>

    <p class="text-sm text-gray-200 mt-2">
        Smart Education Dashboard
    </p>

</div>

        <!-- Navigation -->
        <nav>
            <ul class="space-y-3">

                <li>
                    <a href="/dashboard" class="nav-link flex items-center gap-3 py-3 px-4 glass">
                        📊 Dashboard
                    </a>
                </li>

                <li>
                    <a href="/students" class="nav-link flex items-center gap-3 py-3 px-4 glass">
                        👨‍🎓 Students
                    </a>
                </li>

                <li>
                    <a href="/teachers" class="nav-link flex items-center gap-3 py-3 px-4 glass">
                        👩‍🏫 Teachers
                    </a>
                </li>

                <li>
                    <a href="/courses" class="nav-link flex items-center gap-3 py-3 px-4 glass">
                        📚 Courses
                    </a>
                </li>

                <li>
                    <a href="/enrollments" class="nav-link flex items-center gap-3 py-3 px-4 glass">
                        📝 Enrollments
                    </a>
                </li>

                <li>
                    <a href="/fees" class="nav-link flex items-center gap-3 py-3 px-4 glass">
                        💳 Fees
                    </a>
                </li>

                <li>
                    <a href="/learning" class="nav-link flex items-center gap-3 py-3 px-4 glass">
                        📚 Learning
                    </a>
                </li>


            </ul>
        </nav>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 p-8">



        <!-- Top Header -->
        <div class="bg-linear-to-r from-indigo-500 via-purple-500 to-pink-500 
            shadow-2xl rounded-2xl p-6 mb-6 border border-gray-200 
            text-white animate-fadeIn">
    <h1 class="text-4xl font-bold tracking-wide drop-shadow-lg">
        Welcome to School Management System 🚀
    </h1>

    <p class="mt-2 text-lg opacity-90 hover:opacity-100 transition duration-500 ease-in-out">
        Manage students, teachers, courses, enrollments, and fees efficiently.
    </p>
</div>


        <!-- Dynamic Page Content -->
        <div class="bg-white rounded-2xl shadow-xl p-6 border border-gray-200">
            @if(session('success'))
                <div class="mb-4 rounded-lg bg-green-100 border border-green-200 p-4 text-green-800">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="mb-4 rounded-lg bg-red-100 border border-red-200 p-4 text-red-800">
                    <ul class="list-disc list-inside">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </div>

    </main>

</body>

</html>