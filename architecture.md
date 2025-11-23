# Architecture – Custom CRM for Renovation Projects

## 1. Context & Objectives

This document describes the technical architecture of the **Custom CRM** designed for companies managing energy renovation projects (heat pumps, exterior insulation, attic insulation).

The CRM must:

- Centralize **lead management**, **technical tracking**, and **commercial follow-up**  
- Coordinate multiple roles: **Agent**, **Confirmer**, **Sales Representative**, **Administrator**  
- Improve **productivity**, **traceability**, and **internal communication**  
- Be **modular and scalable** to support future modules (SAV, stock, invoicing, etc.)

> **Tech stack assumption (can be adapted):**
> - Backend: `Laravel` (REST API)
> - Frontend: `React`
> - Database: `PostgreSQL`
> - File storage: Object storage (e.g. S3-compatible)
> - Auth: JWT or session-based with role-based access control

---

## 2. Scope

### In Scope

- Lead management (creation, import, assignment, status tracking)
- Technical sheets for projects (PAC, ITE, combles)
- Calendar / scheduling (visits, installations, follow-ups)
- Dashboard & statistics
- Document management and tax document integration
- User & role management (RBAC)
- Basic integrations:
  - Google Calendar / Outlook
  - Email notifications
  - Electronic signature provider (e.g. DocuSign / Yousign)

### Out of Scope (for v1)

- Full invoicing module
- Stock management
- Customer portal (self-service)
- Mobile native apps (Android / iOS)
- Advanced AI lead scoring (planned for future versions)

---

## 3. High-Level Architecture

The system follows a **classic web application** architecture:

```text
[Browser (React SPA)]
        |
        | HTTPS / JSON (REST API)
        v
[Backend API (Laravel)]
        |
        | SQL (ORM layer)
        v
[PostgreSQL Database]

        |
        | File upload / download
        v
[Object Storage (S3/minio)]

        |
        | External APIs (HTTPs)
        v
[Google Calendar / Outlook / E-sign / Tax API / Email provider]
