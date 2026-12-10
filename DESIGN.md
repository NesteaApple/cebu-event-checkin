# Design System (`DESIGN.md`) — Cebu Event Check-in

Inspired by **AirPortr** (deep midnight-navy curved headers, soft lavender-mist canvas, elevated white rounded sheets, pill inputs & CTAs, corner-bracketed QR code) and **Brevo** (calm left sidebar workspace + dimmed spotlight cutout speech-bubble Product Tour).

## 1. Color Palette
| Token | Hex | Usage |
|---|---|---|
| Midnight Navy | `#080C54` | Curved top hero headers, boarding-pass header, primary dark accents |
| Deep Indigo | `#121870` | Subtle gradient depth inside dark navy headers |
| Royal Indigo (Primary CTA) | `#4B42E8` (hover `#3D34D6`) | Primary pill action buttons (`Register`, `Check In`, `Create Event`) |
| Lavender Mist (Canvas) | `#F3F2FA` | Main page background behind elevated pure-white sheets |
| Lavender Pill (Soft Badge) | `#E6E3FA` / text `#1E1B5E` | Soft metadata pills (`Today`, `Free Admission`, role badges) |
| Surface White | `#FFFFFF` | Elevated cards, sheets, sidebar, modals |
| Hairline Border | `#E4E2F2` | Input pills, card borders, table dividers |
| Ink Primary | `#111330` | Headings & primary labels |
| Ink Muted | `#64678A` | Subtitles, helper text, metadata |
| Semantic Check-in States | Green `#059669` / Amber `#D97706` / Rose `#E11D48` | Strictly reserved for status pills & Door Check-in banners (always icon + text + color) |

## 2. Geometry & Components
- **Sheets & Cards:** `rounded-3xl` (`24px`) for primary sheets/tickets, `rounded-2xl` (`16px`) for secondary cards.
- **Inputs & Buttons:** Pill-shaped (`rounded-full`) inputs with subtle left icons and `rounded-full` primary CTA buttons for unmistakable AirPortr polish.
- **QR Ticket Frame:** Viewfinder L-shaped corner brackets around the SVG QR code on a crisp white card.
- **Staff Layout:** Dedicated fixed left sidebar (`240px` desktop, slide-down drawer on mobile) separating Staff tools cleanly from public attendee pages.
- **Product Tour (Brevo-style):** True dimmed spotlight cutout (`box-shadow: 0 0 0 9999px rgba(17,19,48,0.52)`) on the target element, crisp white speech-bubble popover with directional caret, `×` close button, outlined pill `End tour` + solid dark pill `Continue`.
