@extends('layouts.app')
<!-- Vibrant Courses Section -->
<div class="course-section rounded-3xl p-8 mb-6 text-white">

    <h2 class="text-4xl font-extrabold mb-6 animate-bounce">
        📚 Featured Courses
    </h2>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

        <!-- Course Card -->
        <div class="course-card">
            <h3 class="text-2xl font-bold mb-3">
                Introduction to Web Development
            </h3>

            <p class="text-sm opacity-90 mb-5">
                Learn HTML, CSS, and JavaScript basics to build your first website.
            </p>

            <a href="#" class="course-btn">
                Start Learning →
            </a>
        </div>

        <!-- Course Card -->
        <div class="course-card">
            <h3 class="text-2xl font-bold mb-3">
                Python for Beginners
            </h3>

            <p class="text-sm opacity-90 mb-5">
                Get started with Python programming and solve real-world problems.
            </p>

            <a href="#" class="course-btn">
                Start Learning →
            </a>
        </div>

        <!-- Course Card -->
        <div class="course-card">
            <h3 class="text-2xl font-bold mb-3">
                Data Science Essentials
            </h3>

            <p class="text-sm opacity-90 mb-5">
                Explore data analysis, visualization, and machine learning fundamentals.
            </p>

            <a href="#" class="course-btn">
                Start Learning →
            </a>
        </div>

    </div>

</div>