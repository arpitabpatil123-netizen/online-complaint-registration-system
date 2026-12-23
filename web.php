<?php

// Public Routes
Router::get('/', 'HomeController@index');
Router::get('/login', 'AuthController@login');
Router::get('/signup', 'AuthController@signup');

// User Dashboard Routes
Router::get('/dashboard', 'UserController@dashboard');
Router::get('/tickets/create', 'UserController@createTicket');
Router::get('/tickets/my', 'UserController@myTickets');

// Admin Dashboard Routes
Router::get('/admin/dashboard', 'AdminController@dashboard');
Router::get('/admin/tickets', 'AdminController@tickets');

// Admin Auth Routes
Router::get('/admin/login', 'AuthController@adminLogin');
Router::get('/admin/setup', 'AuthController@adminSignup');

// --- API Routes (AJAX) ---
Router::post('/api/auth/login', 'AuthController@loginApi');
Router::post('/api/auth/signup', 'AuthController@signupApi');
Router::post('/api/auth/admin_signup', 'AuthController@adminSignupApi');
Router::post('/api/auth/logout', 'AuthController@logout');

Router::post('/api/tickets/create', 'UserController@createTicketApi');
Router::get('/api/tickets/user', 'UserController@getTicketsApi');

Router::get('/api/admin/tickets', 'AdminController@getAllTicketsApi');
Router::post('/api/admin/tickets/update', 'AdminController@updateTicketApi');
