# TODO: Fix Library Management System

## 1. Fix Database Migrations
- [ ] Fix peminjamans migration (remove duplicate tanggal_pinjam, add tanggal_kembali properly)
- [ ] Run fresh migrations

## 2. Update Models
- [ ] Add fillable properties to User, Anggota, Buku, Peminjaman models
- [ ] Add relationships between models (Anggota hasMany Peminjaman, Buku hasMany Peminjaman, Peminjaman belongsTo Anggota/Buku)
- [ ] Add role to User fillable

## 3. Fix Controllers
- [ ] Fix AuthController login redirects to use named routes
- [ ] Implement CRUD operations in BukuController
- [ ] Implement CRUD operations in PeminjamanController
- [ ] Add AnggotaController CRUD methods
- [ ] Update AdminController to pass data to views
- [ ] Implement dashboard logic with real data for charts

## 4. Update Routes
- [ ] Add resource routes for anggota, buku, peminjaman
- [ ] Fix route names and middleware

## 5. Fix Views
- [ ] Update views to use dynamic data from controllers
- [ ] Fix layout extends (layouts.admin instead of layout.admin)
- [ ] Add forms for CRUD operations
- [ ] Implement pengembalian functionality

## 6. Add Pengembalian Model/Controller
- [ ] Create Pengembalian model and migration
- [ ] Add pengembalian controller methods
- [ ] Update peminjaman to handle returns

## 7. Dashboard Enhancements
- [ ] Make charts dynamic with real data
- [ ] Add weekly loan recap logic
