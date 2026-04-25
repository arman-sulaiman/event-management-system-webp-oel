Event Management System (PHP + MySQL)

How to run in XAMPP:
1. Copy this folder into: htdocs
   Example: C:\xampp\htdocs\event-management-system

2. Start Apache and MySQL from XAMPP Control Panel.

3. Open phpMyAdmin.

4. Create a database named:
   event_management_system

5. Import the file:
   event_management_system.sql

6. Visit in browser:
   http://localhost/event-management-system/

Default DB settings used in config/db.php:
- host: localhost
- username: root
- password: empty
- database: event_management_system

Main roles:
- Organizer: create, edit, delete events and view registrations
- Participant: browse events, register, cancel registration

Important pages completed:
- organizer/edit_event.php
- organizer/delete_event.php
- organizer/event_registrations.php

Extra included:
- participant/cancel_registration.php
- event_management_system.sql
- simple Bootstrap design
