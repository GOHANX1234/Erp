---
name: EduCore module file mapping
description: Module filenames used by sidebar — all old OrbitERP files removed
---

## Active module files
- modules/academics.php — Academics & Courses
- modules/admissions.php — Admissions (6-stage Kanban)
- modules/faculty.php — Faculty & Staff
- modules/fees.php — Fees & Finance
- modules/library.php — Library & Assets
- modules/reports.php — Reports (tabbed: Overview/Fees/Academics/Staff)
- modules/settings.php — Settings (tab nav via ?tab= param, uses .settings-layout CSS class)

**Why:** Old OrbitERP files (hr.php, finance.php, inventory.php, crm.php, projects.php) were deleted after rebrand.

**How to apply:** Any new sidebar link must use the filenames above. Use `mod_url()` helper for module URLs.
