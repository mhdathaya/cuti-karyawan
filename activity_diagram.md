# Activity Diagram - Sistem E-CUTI

## Diagram Utama - Alur Pengajuan Cuti

```mermaid
flowchart TD
    A[User Login] --> B{Role Check}
    B -->|Admin| C[Admin Dashboard]
    B -->|Karyawan| D[Karyawan Dashboard]
    
    %% Admin Flow
    C --> E[View All Employees]
    C --> F[View Leave Requests]
    C --> G[Approve/Reject Leaves]
    C --> H[Export Reports]
    
    %% Karyawan Flow
    D --> I[Input Cuti Form]
    I --> J{Fill Form Data}
    J -->|Valid| K[Submit Leave Request]
    J -->|Invalid| L[Show Error Message]
    L --> I
    
    K --> M[Check Leave Quota]
    M -->|Quota Available| N[Save to Database]
    M -->|Quota Exceeded| O[Show Quota Error]
    O --> I
    
    N --> P[Status: Pending]
    P --> Q[Admin Review]
    Q --> R{Admin Decision}
    R -->|Approve| S[Status: Approved]
    R -->|Reject| T[Status: Rejected]
    
    S --> U[Notification to Employee]
    T --> U
    
    %% Additional Flows
    D --> V[View Leave History]
    D --> W[View Employee List]
    D --> X[Update Profile]
    
    C --> Y[Manage Employees]
    C --> Z[View Reports]
    
    %% Export Flow
    H --> AA[Generate Excel Report]
    H --> BB[Generate PDF Report]
    AA --> CC[Download CSV File]
    BB --> DD[Print/Save PDF]
```

## Diagram Detail - Proses Pengajuan Cuti

```mermaid
flowchart TD
    A[Karyawan Login] --> B[Access Dashboard]
    B --> C[Click Input Cuti]
    C --> D[Load Form Page]
    
    D --> E[Fill Employee Info]
    E --> F[Auto-filled from Profile]
    F --> G[Enter Leave Details]
    
    G --> H[Select Start Date]
    H --> I[Select End Date]
    I --> J[Enter Reason]
    
    J --> K[Validate Date Format]
    K -->|Invalid| L[Show Date Error]
    L --> H
    
    K -->|Valid| M[Check Date Logic]
    M -->|End < Start| N[Show Date Logic Error]
    N --> I
    
    M -->|Valid| O[Check Leave Quota]
    O --> P{Quota Check}
    P -->|>= 2 Approved| Q[Show Quota Error]
    Q --> D
    
    P -->|< 2 Approved| R[Calculate Days]
    R --> S[Submit Form]
    S --> T[Save to Database]
    T --> U[Set Status: Pending]
    U --> V[Redirect to History]
    V --> W[Show Success Message]
```

## Diagram Admin - Proses Approval

```mermaid
flowchart TD
    A[Admin Login] --> B[Access Admin Dashboard]
    B --> C[View Leave Requests]
    C --> D[Click on Pending Request]
    D --> E[View Request Details]
    
    E --> F[Review Employee Info]
    F --> G[Check Leave History]
    G --> H[Verify Quota Status]
    H --> I[Review Leave Dates]
    I --> J[Read Leave Reason]
    
    J --> K{Make Decision}
    K -->|Approve| L[Click Approve Button]
    K -->|Reject| M[Click Reject Button]
    
    L --> N[Update Status: Approved]
    M --> O[Update Status: Rejected]
    
    N --> P[Send Notification]
    O --> P
    P --> Q[Update Dashboard Stats]
    Q --> R[Return to Requests List]
```

## Diagram Export - Generate Reports

```mermaid
flowchart TD
    A[Admin Access Dashboard] --> B[Click Export Button]
    B --> C{Export Type}
    
    C -->|Excel| D[Generate CSV Report]
    C -->|PDF| E[Generate PDF Report]
    
    D --> F[Query All Leave Requests]
    F --> G[Include Employee Data]
    G --> H[Format as CSV]
    H --> I[Set Headers]
    I --> J[Download File]
    
    E --> K[Query All Leave Requests]
    K --> L[Group by Employee]
    L --> M[Calculate Summary Stats]
    M --> N[Generate HTML Template]
    N --> O[Add Print Styling]
    O --> P[Display Print Page]
    P --> Q[User Print/Save PDF]
```

## Diagram Sistem - Overview

```mermaid
flowchart TD
    A[Sistem E-CUTI] --> B[Authentication]
    B --> C{Role Check}
    
    C -->|Admin| D[Admin Module]
    C -->|Karyawan| E[Karyawan Module]
    
    %% Admin Module
    D --> F[Employee Management]
    D --> G[Leave Management]
    D --> H[Report Generation]
    D --> I[Approval System]
    
    %% Karyawan Module
    E --> J[Leave Request]
    E --> K[History View]
    E --> L[Profile Management]
    E --> M[Employee Directory]
    
    %% Database
    F --> N[(Database)]
    G --> N
    H --> N
    I --> N
    J --> N
    K --> N
    L --> N
    M --> N
    
    %% External
    H --> O[File Export]
    I --> P[Email Notification]
```

## Diagram Kuota Cuti - Business Logic

```mermaid
flowchart TD
    A[Leave Request Submitted] --> B[Check Current Year]
    B --> C[Query Approved Leaves]
    C --> D[Count Approved Requests]
    D --> E{Quota Check}
    
    E -->|< 2 Approved| F[Allow Request]
    E -->|>= 2 Approved| G[Reject Request]
    
    F --> H[Save Request]
    H --> I[Set Status: Pending]
    
    G --> J[Show Error Message]
    J --> K[Return to Form]
    
    %% Admin Approval
    I --> L[Admin Reviews]
    L --> M{Admin Decision}
    M -->|Approve| N[Update Status: Approved]
    M -->|Reject| O[Update Status: Rejected]
    
    N --> P[Increment Approved Count]
    O --> Q[No Change to Count]
    
    P --> R[Update Quota Display]
    Q --> R
```

## Komponen Utama Sistem

### 1. **Authentication & Authorization**
- Login system dengan role-based access
- Admin dan Karyawan memiliki akses berbeda

### 2. **Leave Management**
- Pengajuan cuti dengan validasi kuota
- Approval system untuk admin
- History tracking untuk karyawan

### 3. **Employee Management**
- CRUD operations untuk data karyawan
- Profile management
- Employee directory

### 4. **Reporting System**
- Excel export untuk data mentah
- PDF export untuk laporan formal
- Summary statistics

### 5. **Business Rules**
- Kuota cuti: 2 kali per tahun per karyawan
- Validasi tanggal dan format
- Status tracking: Pending → Approved/Rejected

### 6. **User Interface**
- Dashboard berbeda untuk admin dan karyawan
- Responsive design
- Print-friendly PDF templates

## Teknologi yang Digunakan

- **Backend**: Laravel 12 (PHP 8.2)
- **Database**: SQLite/MySQL
- **Frontend**: Blade templates dengan CSS
- **PDF Generation**: Browser print functionality
- **Export**: CSV dan HTML to PDF
- **Authentication**: Laravel Auth system
