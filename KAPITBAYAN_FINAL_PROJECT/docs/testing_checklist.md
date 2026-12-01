# Testing checklist and execution record

**Status:** Test plan supplied; runtime verification has not been performed in this generated environment. Execute each case on the target XAMPP installation and fill in the Result and Evidence columns before submitting.

| # | Test | Expected result | Result / evidence |
|---|---|---|---|
| 1 | Register valid member | Member record created; password hashed; session starts | Not run |
| 2 | Register duplicate email | Friendly validation error; no duplicate account | Not run |
| 3 | Login valid member/admin | Correct role dashboard opens | Not run |
| 4 | Login invalid password | Access denied without revealing account existence | Not run |
| 5 | Logout | Session cleared and public page opens | Not run |
| 6 | Member opens admin URL | HTTP 403 | Not run |
| 7 | Admin opens member-only route | HTTP 403 | Not run |
| 8 | Submit feedback | Record inserted with unique KB reference | Not run |
| 9 | Upload valid JPG/PNG/WEBP | Image safely stored and preview available | Not run |
| 10 | Upload invalid/oversized file | Upload rejected | Not run |
| 11 | Track own report | Member sees only their report and response history | Not run |
| 12 | Admin changes status and responds | Status/response saved; member notification inserted | Not run |
| 13 | Publish announcement | Public page displays published notice; members notified | Not run |
| 14 | Create/edit/cancel event | Event changes persist and public list reflects status | Not run |
| 15 | Register for event twice | Unique constraint prevents duplicate registration | Not run |
| 16 | Search tables | Matching rows remain visible | Not run |
| 17 | Edit profile/password | New values persist; password remains hashed | Not run |
| 18 | Analytics | Cards/charts reflect actual SQL records | Not run |
| 19 | Export report | CSV downloads with report rows | Not run |
| 20 | Responsive layout | Navigation, forms, and tables usable at mobile widths | Not run |

## Known verification boundary
The source files and SQL schema were generated, but they have not been executed against a live PHP/MySQL server in this session. Do not report these tests as passed until the team runs them on XAMPP and records evidence/screenshots.
