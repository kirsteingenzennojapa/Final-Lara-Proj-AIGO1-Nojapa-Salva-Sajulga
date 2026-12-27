# CAMS Integration Guide

## Shared Layout

Use `<x-app-layout>` for authenticated pages. Shared flash messages and validation errors are rendered in the layout.

## Models

- `App\Models\User`
- `App\Models\Patient`
- `App\Models\Doctor`
- `App\Models\Appointment`

Appointment relationships:

- `Appointment::patient()`
- `Appointment::doctor()`
- `Appointment::user()`

## Authorization

- Use `auth()->user()->isAdmin()` for Admin checks.
- Use the `role:admin` middleware for Admin-only routes.
- Staff cannot manage user accounts or delete application records.

## Future Route Names

Member 2 and Member 3 must use:

- `patients.index`, `patients.create`, `patients.store`, `patients.show`, `patients.edit`, `patients.update`, `patients.destroy`
- `doctors.index`, `doctors.create`, `doctors.store`, `doctors.show`, `doctors.edit`, `doctors.update`, `doctors.destroy`
- `appointments.index`, `appointments.create`, `appointments.store`, `appointments.show`, `appointments.edit`, `appointments.update`, `appointments.destroy`
