# anup-theme — Premium Portfolio & Trading Terminal
> A custom WordPress theme engineered for Full-Stack Developers and F&O Traders.

---

## 🚀 Overview

**anup-theme** is a high-performance, traditional PHP-based WordPress theme built to a **Senior Engineering standard**. It features a modern "White & Blue" SaaS-like aesthetic and provides a robust three-tier portal system for managing freelance clients, stock members, and advisor-led trading signals.

---

![advisor-dashboard](image.png)

## 🎨 Design System

- **Brand Color:** `#2563eb` (Blue 600)
- **Backgrounds:** `#f8fafc` (Slate 50) for pages, `#ffffff` for cards.
- **Typography:**
  - **Primary:** `Inter` (UI/Reading)
  - **Technical:** `JetBrains Mono` (Stock Data/Prices)
- **Aesthetic:** Clean, high-contrast, responsive, and tactile (premium shadows and hover states).

---

## 🔑 User Roles & Permissions

The theme implements three custom roles beyond the standard Admin:

| Role | Access Level | Primary Dashboard |
|---|---|---|
| **Stock Advisor** | Manage all signals, clients, and stock picks. | `/advisor-dashboard` |
| **Stock Member** | View live signals and the suggested portfolio. | `/stock-members` |
| **Client** | View personal project status and assigned portfolio. | `/client-portal` |

---
![stock-members](image-1.png)

## 🏗️ Core Portals

### 1. Advisor Management Terminal
Accessible only to **Advisors** and **Admins**. It allows for:
- One-click creation of **📡 Live Signals** and **📊 Stock Picks**.
- Full **CRUD** (Edit/Delete) control over every stock in the system.
- Direct member assignment via searchable dropdowns.
![client_stock](image-2.png)
### 2. Stock Members Dashboard
A high-utility trading terminal for subscribers:
- **Advisor Suggested Portfolio:** Table showing high-conviction picks with live P&L tracking.
- **Live Market Signals:** Clean cards detailing Entry, Target, and Stop Loss logic.
- **Market Sentiment:** Real-time Bullish/Bearish volume analysis.
![alt text](image-3.png)
### 3. Client Portal
A private space for your freelance clients:
- **Project Milestones:** Visual tracking of active development work.
- **Personal Portfolio:** Tracking of specific stocks you've suggested only to them.
- **Quick Files:** One-click downloads for invoices and project briefs.

---
![alt text](image-4.png)
## 📊 Live Tracking System

The theme features a **Live Stock Performance** engine (`js/client-portal.js`):
- It automatically detects symbols (e.g., TCS, INFY) on the page.
- It calculates real-time **Profit & Loss (P&L)** based on the suggested entry price.
- It updates the UI every 5 seconds with color-coded (Green/Red) status indicators.
- *Technical Note:* Currently uses a high-fidelity simulation. Can be plugged into any NSE/BSE API.

---

## 🛠️ Installation & Setup

1. **Activate Theme:** Select `anup-theme` in the WP Dashboard.
2. **Assign Templates:** Create pages and assign their specific PHP templates:
   - Homepage → `Home`
   - About → `About`
   - Work → `Work`
   - Contact → `Contact`
   - Advisor Terminal → `Advisor Dashboard`
   - Stock Members → `Stock Members`
   - Client Portal → `Client Portal`
   - Login → `Client Login`
3. **Set Navigation:** Go to `Appearance > Menus` and assign your links to the `menu-1` (Primary) location.
4. **Permalinks:** The theme is optimized for the `index.php?pagename=...` structure for maximum server compatibility.

---

## 📁 Technical Architecture

- `inc/admin-stocks.php`: Custom Admin UI and Stock Management logic.
- `inc/portal-gate.php`: Intelligent role-based redirection and portal security.
- `inc/roles.php`: Definition of Advisor, Member, and Client capabilities.
- `css/base.css`: Global design system variables and fluid typography.
- `css/components.css`: Modern UI utility classes (Spacing, Grids, Buttons).

---

*Built with ❤️ by Anup Kankale*
