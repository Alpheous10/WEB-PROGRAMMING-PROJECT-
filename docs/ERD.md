# Database ERD

```mermaid
erDiagram
 USERS ||--o{ EVENTS : creates
 USERS ||--o{ EVENT_REGISTRATIONS : registers
 EVENTS ||--o{ EVENT_REGISTRATIONS : receives
 USERS ||--o{ RESOURCES : uploads
 USERS ||--o{ RESOURCE_VIEWS : views
 RESOURCES ||--o{ RESOURCE_VIEWS : viewed
 USERS ||--o{ TRAINING_PROGRESS : tracks
 RESOURCES ||--o{ TRAINING_PROGRESS : supports
 USERS ||--o{ FORUM_TOPICS : authors
 USERS ||--o{ FORUM_REplies : authors
 FORUM_TOPICS ||--o{ FORUM_REplies : receives
 USERS ||--o{ MENTORSHIPS : mentor
 USERS ||--o{ MENTORSHIPS : mentee
 USERS ||--o| MENTOR_PROFILES : has

 USERS {int id PK string email UK string full_name string role}
 EVENTS {int id PK string title string type datetime event_date int capacity}
 EVENT_REGISTRATIONS {int id PK int event_id FK int user_id FK string status}
 RESOURCES {int id PK string title string category string file_or_url}
 TRAINING_PROGRESS {int id PK int user_id FK int resource_id FK int percent_complete}
 FORUM_TOPICS {int id PK int user_id FK string title string category}
 FORUM_REplies {int id PK int topic_id FK int user_id FK string body}
 MENTORSHIPS {int id PK int mentor_id FK int mentee_id FK string status}
 MENTOR_PROFILES {int user_id PK string expertise string availability}
```
