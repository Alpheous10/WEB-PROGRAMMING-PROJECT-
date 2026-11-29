# System Architecture

```mermaid
flowchart LR
 Browser -->|HTTP/HTTPS| Apache[Apache + PHP 8]
 Apache -->|PDO prepared statements| MySQL[(MySQL/MariaDB)]
 Apache -->|Profile and resource files| Storage[(uploads directory)]
```

Navigation is shared through `includes/header.php` and `includes/footer.php`. Guest users see public and authentication links; members see dashboard, community and mentorship; administrators also see the guarded admin area.

```mermaid
sequenceDiagram
 participant U as Member
 participant P as PHP
 participant DB as MySQL
 U->>P: Submit registration
 P->>DB: Prepared INSERT
 DB-->>P: Account created
 P-->>U: Redirect to login
```

Other workflows: login verifies password, creates a session and redirects by role; event registration checks CSRF and capacity then inserts a unique registration; mentorship requests create pending records; mentors accept or decline; administrator reports aggregate users and participation and can export CSV.
