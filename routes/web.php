<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\TicketExportController;
use App\Http\Controllers\TicketVerificationController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
Route::get('today', [TicketController::class, 'today'])->name('tickets.today');

Route::patch('tickets/{ticket}/status', [TicketController::class, 'updateStatus'])->name('tickets.status');
Route::patch('tickets/{ticket}/tanggal', [TicketController::class, 'updateDates'])->name('tickets.dates');
Route::resource('tickets', TicketController::class);

Route::get('verifikasi', [TicketVerificationController::class, 'index'])->name('verifications.index');
Route::get('verifikasi/{ticket}', [TicketVerificationController::class, 'show'])->name('verifications.show');
Route::get('tickets/{ticket}/verifikasi', [TicketVerificationController::class, 'edit'])->name('verifications.edit');
Route::put('tickets/{ticket}/verifikasi', [TicketVerificationController::class, 'update'])->name('verifications.update');

Route::get('export', [TicketExportController::class, 'index'])->name('exports.index');
Route::get('tickets/{ticket}/export/txt', [TicketExportController::class, 'ticketText'])->name('exports.ticket-text');
Route::get('export/daftar-ticket', [TicketExportController::class, 'daftarTicket'])->name('exports.tickets');
Route::get('export/daftar-ticket/pdf', [TicketExportController::class, 'daftarTicketPdf'])->name('exports.tickets-pdf');
Route::get('export/bukti-pengecekan', [TicketExportController::class, 'buktiPengecekan'])->name('exports.verifications');
Route::get('export/bukti-pengecekan/pdf', [TicketExportController::class, 'buktiPengecekanPdf'])->name('exports.verifications-pdf');
Route::get('export/tiket-selesai', [TicketExportController::class, 'tiketSelesai'])->name('exports.finished');
Route::get('export/tiket-selesai/pdf', [TicketExportController::class, 'tiketSelesaiPdf'])->name('exports.finished-pdf');
