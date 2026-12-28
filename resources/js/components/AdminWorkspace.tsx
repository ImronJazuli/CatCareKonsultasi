"use client";

import {
  useCallback,
  useEffect,
  useId,
  useLayoutEffect,
  useMemo,
  useRef,
  useState,
  type ButtonHTMLAttributes,
  type CSSProperties,
  type FormEvent,
  type KeyboardEvent as ReactKeyboardEvent,
  type ReactNode,
} from "react";
import {
  AnimatePresence,
  MotionConfig,
  animate,
  motion,
  useMotionValue,
  useMotionValueEvent,
  useReducedMotion,
  useTransform,
} from "motion/react";
import {
  ArrowRight,
  ArrowUp,
  Bell,
  Calendar,
  CalendarCheck,
  Camera,
  Check,
  Clock,
  CreditCard,
  FileText,
  Home,
  Info,
  LayoutGrid,
  LogOut,
  Mail,
  MessageSquare,
  Minus,
  Moon,
  Package,
  Pencil,
  Plus,
  Printer,
  QrCode,
  RefreshCw,
  ScanLine,
  Search,
  Settings,
  ShoppingCart,
  Sparkles,
  Stethoscope,
  Store,
  Sun,
  Trash2,
  TriangleAlert,
  UserCheck,
  UserPlus,
  Users,
  UserX,
  Wallet,
  X,
  type LucideIcon,
} from "lucide-react";

export type CorbelPalette = "catcare" | "pastel" | "mono" | "ocean" | "sage";
export type CorbelTheme = "light" | "dark";
export type UserRole = "admin" | "dokter" | "customer";
export type TabId = "dashboard" | "pos" | "products" | "orders" | "schedules" | "reservations" | "payments" | "references" | "reports" | "users";
export type View = TabId | "settings";

export interface WorkspaceNotificationLog {
  id: number;
  userId: number | null;
  recipientName: string;
  recipientEmail: string;
  channel: string;
  eventType: string;
  subject: string;
  status: string;
  errorMessage: string | null;
  sentAtLabel: string;
}

export interface WorkspaceReportSummary {
  reservationsTotal: number;
  reservationsConfirmed: number;
  reservationsCheckedIn: number;
  reservationsCompleted: number;
  reservationsCancelled: number;
  dpRevenueTotal: number;
  finalRevenueTotal: number;
  pendingRevenueTotal: number;
  stockInTotal: number;
  stockOutTotal: number;
  emailSentTotal: number;
  emailFailedTotal: number;
}

export interface WorkspaceReservation {
  id: number;
  reservationCode: string;
  customerId: number;
  customerName: string;
  customerEmail: string;
  petId: number;
  petName: string;
  petSpecies: string;
  petAvatarUrl?: string;
  petAvatarSource?: string;
  doctorId: number | null;
  doctorName: string;
  roomName: string;
  scheduleId: number | null;
  scheduledAt: string | null;
  scheduledAtLabel: string;
  complaintSummary: string | null;
  status: string;
  statusLabel: string;
  dpAmount: number;
  totalFee: number;
  paidTotal: number;
  remainingBalance: number;
  hasPaidDp: boolean;
  hasPaidPelunasan: boolean;
  qrToken: string | null;
  qrIssuedAtLabel: string | null;
  dpPaidAtLabel: string | null;
  attendedAtLabel: string | null;
  completedAtLabel: string | null;
  statusUpdatedAtLabel: string | null;
}

export interface WorkspacePayment {
  id: number;
  paymentCode: string;
  reservationId: number;
  reservationCode: string;
  customerName: string;
  type: "dp" | "pelunasan" | string;
  typeLabel: string;
  amount: number;
  paymentChannel: string | null;
  midtransOrderId: string | null;
  status: string;
  statusLabel: string;
  paidAtLabel: string | null;
  verifiedByName: string | null;
  verifiedAtLabel: string | null;
  verificationNote: string | null;
  statusUpdatedAtLabel: string | null;
  createdAtLabel: string;
}

export interface WorkspaceChatbotReference {
  id: number;
  title: string;
  category: string;
  petType: string;
  keywords: string | null;
  content: string;
  urgencyHint: string | null;
  isActive: boolean;
  updatedByName: string;
  updatedAtLabel: string;
}

export interface WorkspaceDoctorOption {
  id: number;
  name: string;
  email: string;
  specialization: string;
  isAvailable: boolean;
  roomName: string;
  hue: number;
}

export interface WorkspacePracticeSchedule {
  id: number;
  doctorId: number;
  doctorName: string;
  dayOfWeek: number;
  dayLabel: string;
  startTime: string;
  endTime: string;
  timeRangeLabel: string;
  roomName: string;
  quota: number;
  isActive: boolean;
  notes: string | null;
}

export interface WorkspaceManagedUser {
  id: number;
  name: string;
  email: string;
  phone: string | null;
  role: UserRole;
  roleLabel: string;
  isActive: boolean;
  isVerified: boolean;
  hasGoogle: boolean;
  createdAtLabel: string;
  hue: number;
}

export interface WorkspaceProduct {
  id: number;
  sku?: string | null;
  name: string;
  category: string;
  price: number;
  stock: number;
  description: string | null;
  isActive?: boolean;
  hue: number;
}

export interface WorkspaceStockMovement {
  id: number;
  productId: number;
  productName: string;
  productSku: string | null;
  actorName: string;
  type: "in" | "out" | "adjustment" | string;
  typeLabel: string;
  quantity: number;
  stockBefore: number;
  stockAfter: number;
  referenceType: string | null;
  referenceId: number | null;
  notes: string | null;
  createdAtLabel: string;
}

export interface OrderLine {
  name: string;
  qty: number;
  price: number;
  subtotal: number;
  hue: number;
}

export interface WorkspaceOrder {
  id: number;
  invoiceCode: string;
  customer: string;
  cashier: string;
  hue: number;
  channel: "store";
  payment: string;
  status: "paid";
  totalAmount: number;
  paidAmount: number;
  changeAmount: number;
  notes: string | null;
  placedMinutes: number;
  createdAtLabel: string;
  isToday: boolean;
  receiptUrl: string;
  lines: OrderLine[];
}

export interface WorkspaceNotice {
  id: string;
  kind: "stock" | "tx";
  text: string;
  ago: number;
}

export interface WorkspaceAnalytics {
  currentYear: number;
  currentMonthIndex: number;
  todaySales: number;
  yesterdaySales: number;
  todayTransactionsCount: number;
  todayItemsSold: number;
  shiftSales: number;
  shiftCount: number;
  monthSales: number;
  prevMonthSales: number;
  monthItemsSold: number;
  prevMonthItemsSold: number;
  monthTransactionsCount: number;
  avgOrderValue: number;
  lowStockCount: number;
  outOfStockCount: number;
  totalProductsCount: number;
  totalUsersCount?: number;
  activeUsersCount?: number;
  doctorsCount?: number;
  customersCount?: number;
  activeSchedulesCount?: number;
  activeReferencesCount?: number;
  pendingDpCount?: number;
  confirmedReservationsCount?: number;
  pendingPaymentsCount?: number;
  monthlyRevenue: { cur: number[]; prev: number[] };
  heatmap: number[][];
  paymentBreakdown: { label: string; value: number }[];
  dailyTrend: number[];
}

export interface AdminBootstrapData {
  storeName: string;
  posEnabled?: boolean;
  clinicRoomName?: string;
  dpAmount?: number;
  initialTab?: View;
  initialOrderId?: number | null;
  initialProductModal?: "create" | null;
  initialEditProductId?: number | null;
  user: {
    id: number;
    name: string;
    email: string;
    role: UserRole;
    roleLabel: string;
    canManageProducts: boolean;
    canManageUsers?: boolean;
  };
  urls: {
    data: string;
    checkout: string | null;
    profile: string;
    logout: string;
    chat: string;
    home: string;
    dokterPanel?: string | null;
    productsStore: string | null;
    productsBase: string | null;
    usersStore?: string | null;
    usersBase?: string | null;
    practiceSchedulesStore?: string | null;
    practiceSchedulesBase?: string | null;
    chatbotReferencesStore?: string | null;
    chatbotReferencesBase?: string | null;
    reservationsBase?: string | null;
    reservationsScanQr?: string | null;
    paymentsBase?: string | null;
    reportsExportBase?: string | null;
    tabUrls: Partial<Record<TabId, string | null>>;
  };
  categories: string[];
  paymentMethods: string[];
  allowedRoles?: { value: UserRole; label: string }[];
  products: WorkspaceProduct[];
  orders: WorkspaceOrder[];
  managedUsers?: WorkspaceManagedUser[];
  doctors?: WorkspaceDoctorOption[];
  practiceSchedules?: WorkspacePracticeSchedule[];
  stockMovements?: WorkspaceStockMovement[];
  chatbotReferences?: WorkspaceChatbotReference[];
  chatbotReferenceCategories?: string[];
  reservations?: WorkspaceReservation[];
  payments?: WorkspacePayment[];
  notificationLogs?: WorkspaceNotificationLog[];
  reportSummary?: WorkspaceReportSummary;
  notices: WorkspaceNotice[];
  analytics: WorkspaceAnalytics;
}

/* ── motion vocabulary: things arrive fast and settle long ─────────────── */
const EXPO: [number, number, number, number] = [0.16, 1, 0.3, 1];
const IN_OUT: [number, number, number, number] = [0.65, 0, 0.35, 1];
const BACK: [number, number, number, number] = [0.22, 1, 0.36, 1];
const CALM: [number, number, number, number] = [0.22, 1, 0.36, 1];

/* ── formatters (IDR / Bahasa Indonesia) ────────────────────────────────── */
const money = (n: number) => `Rp ${Math.round(n).toLocaleString("id-ID")}`;
const moneyShort = (n: number) => {
  const abs = Math.abs(n);
  if (abs >= 1_000_000) return `Rp ${(n / 1_000_000).toFixed(1).replace(/\.0$/, "")}jt`;
  if (abs >= 1_000) return `Rp ${Math.round(n / 1_000)}rb`;
  return `Rp ${Math.round(n)}`;
};
const num = (n: number) => Math.round(n).toLocaleString("id-ID");
const initialsOf = (name: string) =>
  name
    .replace(/&/g, "")
    .split(/\s+/)
    .filter(Boolean)
    .slice(0, 2)
    .map((w) => w.charAt(0).toUpperCase())
    .join("");

function relTime(min: number) {
  if (min < 1) return "baru saja";
  if (min < 60) return `${Math.round(min)} menit lalu`;
  if (min < 1440) return `${Math.round(min / 60)} jam lalu`;
  const d = Math.round(min / 1440);
  return d === 1 ? "kemarin" : `${d} hari lalu`;
}

function calcDelta(current: number, previous: number): number {
  if (previous <= 0) return current > 0 ? 1 : 0;
  return (current - previous) / previous;
}

function getCsrfToken(): string {
  return document.querySelector('meta[name="csrf-token"]')?.getAttribute("content") ?? "";
}

const MONTHS = ["Jan", "Feb", "Mar", "Apr", "Mei", "Jun", "Jul", "Agu", "Sep", "Okt", "Nov", "Des"];
const DAYS = ["Sen", "Sel", "Rab", "Kam", "Jum", "Sab", "Min"];
const DAYPARTS = ["00:00 – 08:00", "08:00 – 12:00", "12:00 – 16:00", "16:00 – 24:00"];
const DAYPART_SHORT = ["00–08", "08–12", "12–16", "16–24"];
const LOW_STOCK_LIMIT = 5;
const fillY = (v: number, max: number) => (1 - Math.min(1, max > 0 ? v / max : 0)) * 100;

/* =========================================================================
   Styles: BCR Petcare Primary Purple + Corbel Palettes (Light & Dark)
   ========================================================================= */
const STYLE = `
.cb{
  --cb-bg:#f4f3ff;--cb-mesh-a:#dad0ff;--cb-mesh-b:#c5e4f5;--cb-mesh-c:#f3d4eb;
  --cb-glass:rgba(255,255,255,.56);--cb-glass-2:rgba(255,255,255,.72);--cb-glass-3:rgba(255,255,255,.9);--cb-rim:rgba(255,255,255,.88);
  --cb-float:#fcfbff;--cb-surface:#fcfbff;--cb-surface-2:rgba(255,255,255,.6);
  --cb-well:rgba(35,33,66,.06);--cb-line:rgba(35,33,66,.09);--cb-line-2:rgba(35,33,66,.16);
  --cb-shadow:0 1px 0 rgba(255,255,255,.76) inset,0 24px 48px -30px rgba(72,53,155,.26);
  --cb-shadow-lift:0 1px 2px rgba(35,33,66,.06),0 14px 30px -16px rgba(72,53,155,.28);
  --cb-shadow-pop:0 24px 60px -18px rgba(35,33,66,.32),0 2px 6px rgba(35,33,66,.08);
  --cb-text:#232142;--cb-muted:#55527a;--cb-faint:#68658c;
  --cb-primary:#6e56cf;--cb-primary-2:#b7a9f5;--cb-primary-ink:#543cb8;--cb-primary-soft:#e9e5ff;
  --cb-pill:#232142;--cb-on-pill:#f7f6ff;--cb-dock:#232142;--cb-on-dock:#f7f6ff;
  --cb-sky:#d8cffd;--cb-mint:#b7ebd6;--cb-coral:#f8cabf;--cb-lemon:#f6e8a6;
  --cb-ocean:#2b235a;--cb-oc-1:#d0c4ff;--cb-oc-2:#9ce3ca;--cb-oc-3:#ffeaa0;--cb-sat:1;
  --cb-c1:#6e56cf;--cb-c2:#a594f2;--cb-c3:#22997a;--cb-c4:#e0785a;--cb-c5:#d19724;
  --cb-hatch:rgba(110,86,207,.22);--cb-hatch-bg:rgba(110,86,207,.05);
  --cb-heat-0:#eae8f8;--cb-heat-1:#d9d1fa;--cb-heat-2:#b6a6f3;--cb-heat-3:#8b74e2;--cb-heat-4:#6e56cf;
  --cb-up:#1c7a5f;--cb-up-soft:#d5f1e6;--cb-down:#b83d2c;--cb-down-soft:#fbe2de;
  --cb-warn:#8a5a08;--cb-warn-soft:#f7ecd1;--cb-sea:#5241a8;--cb-sea-soft:#e9e5ff;
  --background:var(--cb-bg);--foreground:var(--cb-text);--muted-foreground:var(--cb-muted);--border:var(--cb-line);--card:var(--cb-float);
  color-scheme:light;color:var(--cb-text);background:var(--cb-bg);
  font-family:'Google Sans','Segoe UI Variable Display','Segoe UI','Helvetica Neue',ui-sans-serif,system-ui,-apple-system,sans-serif;
  font-size:14px;font-weight:500;line-height:1.45;font-variant-numeric:tabular-nums;-webkit-font-smoothing:antialiased;
}
.cb[data-theme="dark"]{
  --cb-bg:#0d0c18;--cb-mesh-a:rgba(110,86,207,.34);--cb-mesh-b:rgba(46,160,128,.22);--cb-mesh-c:rgba(218,120,168,.16);
  --cb-glass:rgba(255,255,255,.055);--cb-glass-2:rgba(255,255,255,.09);--cb-glass-3:#1c1a30;--cb-rim:rgba(255,255,255,.085);
  --cb-float:#19172b;--cb-surface:#161427;--cb-surface-2:rgba(255,255,255,.06);
  --cb-well:rgba(255,255,255,.07);--cb-line:rgba(255,255,255,.09);--cb-line-2:rgba(255,255,255,.17);
  --cb-shadow:0 1px 0 rgba(255,255,255,.05) inset,0 24px 48px -30px rgba(0,0,0,.72);
  --cb-shadow-lift:0 1px 2px rgba(0,0,0,.3),0 14px 32px -16px rgba(0,0,0,.75);
  --cb-shadow-pop:0 24px 60px -18px rgba(0,0,0,.72),0 0 0 1px rgba(255,255,255,.09);
  --cb-text:#f1efff;--cb-muted:#b5b1d2;--cb-faint:#9490b5;
  --cb-primary:#a994ff;--cb-primary-2:#d2c6ff;--cb-primary-ink:#d8ceff;--cb-primary-soft:rgba(169,148,255,.16);
  --cb-pill:#f1efff;--cb-on-pill:#151326;--cb-dock:rgba(255,255,255,.085);--cb-on-dock:#f1efff;--cb-ocean:#292154;
  --cb-c1:#a994ff;--cb-c2:#d6ccff;--cb-c3:#5fcaa8;--cb-c4:#f09a82;--cb-c5:#e7b552;
  --cb-hatch:rgba(169,148,255,.26);--cb-hatch-bg:rgba(169,148,255,.06);
  --cb-heat-0:#18162a;--cb-heat-1:#2a2352;--cb-heat-2:#403282;--cb-heat-3:#6550bf;--cb-heat-4:#a994ff;
  --cb-up:#6fd3b0;--cb-up-soft:rgba(111,211,176,.13);--cb-down:#f2937c;--cb-down-soft:rgba(242,147,124,.13);
  --cb-warn:#e8bd62;--cb-warn-soft:rgba(232,189,98,.13);--cb-sea:#c4b6ff;--cb-sea-soft:rgba(169,148,255,.16);
  color-scheme:dark;
}
.cb[data-palette="pastel"]{
  --cb-bg:#e6ecef;--cb-mesh-a:#bcd9f2;--cb-mesh-b:#bfe6d6;--cb-mesh-c:#f6cfc7;
  --cb-float:#fbfcfd;--cb-surface:#fbfcfd;--cb-text:#14202a;--cb-muted:#4c5a65;--cb-faint:#5f6d78;
  --cb-primary:#2a6f9a;--cb-primary-2:#8ec3ea;--cb-primary-ink:#1d5578;--cb-primary-soft:#d6e8f5;
  --cb-pill:#14202a;--cb-on-pill:#f3f7f8;--cb-dock:#14202a;--cb-on-dock:#f3f7f8;
  --cb-sky:#a9d2f1;--cb-mint:#a7e1ca;--cb-coral:#f6b4a3;--cb-lemon:#f1e08f;
  --cb-ocean:#1f4d6a;--cb-oc-1:#a9d2f1;--cb-oc-2:#a7e1ca;--cb-oc-3:#f1e08f;
  --cb-c1:#2a6f9a;--cb-c2:#8ec3ea;--cb-c3:#2f9a7e;--cb-c4:#df7659;--cb-c5:#cf9426;
  --cb-hatch:rgba(42,111,154,.22);--cb-hatch-bg:rgba(42,111,154,.05);
  --cb-heat-0:#e3ebef;--cb-heat-1:#cbe1f0;--cb-heat-2:#98c5e5;--cb-heat-3:#5a9bc8;--cb-heat-4:#2a6f9a;
  --cb-sea:#1b6e78;--cb-sea-soft:#d3ecee;
}
.cb[data-palette="pastel"][data-theme="dark"]{
  --cb-bg:#0c1216;--cb-mesh-a:rgba(70,140,200,.32);--cb-mesh-b:rgba(46,160,128,.24);--cb-mesh-c:rgba(230,120,95,.15);
  --cb-glass-3:#1d272e;--cb-float:#1a242b;--cb-surface:#172129;
  --cb-text:#e8eef1;--cb-muted:#a7b3bb;--cb-faint:#8d9aa3;
  --cb-primary:#79b6e3;--cb-primary-2:#a9d2f1;--cb-primary-ink:#a9d2f1;--cb-primary-soft:rgba(121,182,227,.15);
  --cb-pill:#e8eef1;--cb-on-pill:#0f171c;--cb-dock:rgba(255,255,255,.08);--cb-on-dock:#e8eef1;--cb-ocean:#24597a;
  --cb-c1:#79b6e3;--cb-c2:#b8daf3;--cb-c3:#5fcaa8;--cb-c4:#f09a82;--cb-c5:#e7b552;
  --cb-hatch:rgba(140,195,235,.26);--cb-hatch-bg:rgba(140,195,235,.06);
  --cb-heat-0:#172128;--cb-heat-1:#1d3a50;--cb-heat-2:#27597b;--cb-heat-3:#3e83b4;--cb-heat-4:#8ec3ea;
  --cb-sea:#6ccbd3;--cb-sea-soft:rgba(108,203,211,.13);
}
.cb[data-palette="mono"]{
  --cb-bg:#efefed;--cb-mesh-a:#e1e1de;--cb-mesh-b:#f9f9f7;--cb-mesh-c:#e6e6e3;
  --cb-glass:rgba(255,255,255,.64);--cb-glass-2:rgba(255,255,255,.78);--cb-glass-3:rgba(255,255,255,.94);--cb-rim:rgba(255,255,255,.92);
  --cb-float:#fcfcfb;--cb-surface:#fcfcfb;
  --cb-well:rgba(17,17,17,.06);--cb-line:rgba(17,17,17,.09);--cb-line-2:rgba(17,17,17,.17);
  --cb-shadow:0 1px 0 rgba(255,255,255,.8) inset,0 22px 44px -30px rgba(0,0,0,.22);
  --cb-text:#121212;--cb-muted:#4f4f4c;--cb-faint:#636360;
  --cb-primary:#121212;--cb-primary-2:#a3a39e;--cb-primary-ink:#121212;--cb-primary-soft:#e4e4e1;
  --cb-pill:#121212;--cb-on-pill:#f6f6f4;--cb-dock:#121212;--cb-on-dock:#f6f6f4;
  --cb-sky:#121212;--cb-mint:#ffffff;--cb-lemon:#e2e2de;--cb-coral:#d2d2cd;
  --cb-ocean:#121212;--cb-oc-1:#ffffff;--cb-oc-2:#8e8e89;--cb-oc-3:#cfcfca;
  --cb-c1:#121212;--cb-c2:#b4b4af;--cb-c3:#6a6a66;--cb-c4:#8e8e89;--cb-c5:#c8c8c3;
  --cb-hatch:rgba(0,0,0,.16);--cb-hatch-bg:rgba(0,0,0,.035);
  --cb-heat-0:#e8e8e5;--cb-heat-1:#d0d0cc;--cb-heat-2:#a6a6a1;--cb-heat-3:#696965;--cb-heat-4:#121212;
  --cb-sea:#3f3f3c;--cb-sea-soft:#e4e4e1;--cb-sat:0;
}
.cb[data-palette="mono"][data-theme="dark"]{
  --cb-bg:#0b0b0b;--cb-mesh-a:rgba(255,255,255,.05);--cb-mesh-b:rgba(255,255,255,.025);--cb-mesh-c:rgba(255,255,255,.035);
  --cb-glass:rgba(255,255,255,.045);--cb-glass-2:rgba(255,255,255,.08);--cb-glass-3:#202020;--cb-rim:rgba(255,255,255,.075);
  --cb-float:#1a1a1a;--cb-surface:#161616;
  --cb-well:rgba(255,255,255,.065);--cb-line:rgba(255,255,255,.085);--cb-line-2:rgba(255,255,255,.16);
  --cb-shadow:0 1px 0 rgba(255,255,255,.05) inset,0 24px 48px -30px rgba(0,0,0,.8);
  --cb-text:#ededeb;--cb-muted:#a9a9a5;--cb-faint:#8e8e8a;
  --cb-primary:#ededeb;--cb-primary-2:#6c6c68;--cb-primary-ink:#ffffff;--cb-primary-soft:rgba(255,255,255,.1);
  --cb-pill:#ededeb;--cb-on-pill:#111111;--cb-dock:rgba(255,255,255,.08);--cb-on-dock:#ededeb;
  --cb-sky:#f0f0ee;--cb-mint:#d6d6d2;--cb-lemon:#c2c2bd;--cb-coral:#ababa6;--cb-ocean:#222222;
  --cb-c1:#ededeb;--cb-c2:#6c6c68;--cb-c3:#a9a9a5;--cb-c4:#8e8e8a;--cb-c5:#c4c4bf;
  --cb-hatch:rgba(255,255,255,.2);--cb-hatch-bg:rgba(255,255,255,.04);
  --cb-heat-0:#1a1a1a;--cb-heat-1:#2e2e2e;--cb-heat-2:#4c4c4a;--cb-heat-3:#8a8a86;--cb-heat-4:#ededeb;
  --cb-sea:#c4c4bf;--cb-sea-soft:rgba(255,255,255,.1);
}
.cb[data-palette="ocean"]{
  --cb-bg:#e4ebf0;--cb-mesh-a:#b4d3ef;--cb-mesh-b:#b6e2e6;--cb-mesh-c:#cfe0f3;
  --cb-text:#14202a;--cb-muted:#4c5a65;--cb-faint:#5f6d78;
  --cb-primary:#2a6f9a;--cb-primary-2:#8ec3ea;--cb-primary-ink:#1d5578;--cb-primary-soft:#d6e8f5;
  --cb-pill:#14202a;--cb-on-pill:#f3f7f8;--cb-dock:#14202a;--cb-on-dock:#f3f7f8;
  --cb-sky:#9fcbef;--cb-mint:#9fdce0;--cb-lemon:#cfe3f5;--cb-coral:#8fc6d6;
  --cb-ocean:#173f5f;--cb-oc-1:#9fcbef;--cb-oc-2:#9fdce0;--cb-oc-3:#ffffff;
  --cb-c1:#2a6f9a;--cb-c2:#8ec3ea;--cb-c3:#2f9a7e;--cb-c4:#df7659;--cb-c5:#cf9426;
  --cb-heat-0:#e3ebef;--cb-heat-1:#cbe1f0;--cb-heat-2:#98c5e5;--cb-heat-3:#5a9bc8;--cb-heat-4:#2a6f9a;
  --cb-sea:#1b6e78;--cb-sea-soft:#d3ecee;
}
.cb[data-palette="ocean"][data-theme="dark"]{
  --cb-bg:#0a1118;--cb-mesh-a:rgba(60,130,200,.34);--cb-mesh-b:rgba(40,160,170,.24);--cb-mesh-c:rgba(90,140,210,.16);
  --cb-glass-3:#1d272e;--cb-float:#1a242b;--cb-surface:#172129;
  --cb-text:#e8eef1;--cb-muted:#a7b3bb;--cb-faint:#8d9aa3;
  --cb-primary:#79b6e3;--cb-primary-2:#a9d2f1;--cb-primary-ink:#a9d2f1;--cb-primary-soft:rgba(121,182,227,.15);
  --cb-pill:#e8eef1;--cb-on-pill:#0f171c;--cb-dock:rgba(255,255,255,.08);--cb-on-dock:#e8eef1;--cb-ocean:#1e4c70;
  --cb-c1:#79b6e3;--cb-c2:#b8daf3;--cb-c3:#5fcaa8;--cb-c4:#f09a82;--cb-c5:#e7b552;
  --cb-heat-0:#172128;--cb-heat-1:#1d3a50;--cb-heat-2:#27597b;--cb-heat-3:#3e83b4;--cb-heat-4:#8ec3ea;
  --cb-sea:#6ccbd3;--cb-sea-soft:rgba(108,203,211,.13);
}
.cb[data-palette="sage"]{
  --cb-bg:#e9ebe4;--cb-mesh-a:#cfe3c8;--cb-mesh-b:#e6e2c6;--cb-mesh-c:#c9e2d6;
  --cb-text:#14202a;--cb-muted:#4c5a65;--cb-faint:#5f6d78;
  --cb-primary:#2f6b4f;--cb-primary-2:#9ccdb2;--cb-primary-ink:#245640;--cb-primary-soft:#dcede3;
  --cb-pill:#14202a;--cb-on-pill:#f3f7f8;--cb-dock:#14202a;--cb-on-dock:#f3f7f8;
  --cb-sky:#bfe0c4;--cb-mint:#a9dcc6;--cb-lemon:#ece2a8;--cb-coral:#e9c9a7;
  --cb-ocean:#234a3a;--cb-oc-1:#bfe0c4;--cb-oc-2:#ece2a8;--cb-oc-3:#ffffff;
  --cb-c1:#2f6b4f;--cb-c2:#9ccdb2;--cb-c3:#5c9a3e;--cb-c4:#d0864f;--cb-c5:#c79a2a;
  --cb-hatch:rgba(47,107,79,.22);--cb-hatch-bg:rgba(47,107,79,.05);
  --cb-heat-0:#e5ebe3;--cb-heat-1:#cfe5d6;--cb-heat-2:#9fcbb0;--cb-heat-3:#5f9e7c;--cb-heat-4:#2f6b4f;
  --cb-sea:#245640;--cb-sea-soft:#dcede3;
}
.cb[data-palette="sage"][data-theme="dark"]{
  --cb-bg:#0c120f;--cb-mesh-a:rgba(80,160,110,.28);--cb-mesh-b:rgba(200,180,90,.14);--cb-mesh-c:rgba(60,150,130,.2);
  --cb-glass-3:#19231d;--cb-float:#17211c;--cb-surface:#141e18;
  --cb-text:#e8eef1;--cb-muted:#a7b3bb;--cb-faint:#8d9aa3;
  --cb-primary:#8fd1ad;--cb-primary-2:#b9e3c8;--cb-primary-ink:#b9e3c8;--cb-primary-soft:rgba(143,209,173,.15);
  --cb-pill:#e8eef1;--cb-on-pill:#0f171c;--cb-dock:rgba(255,255,255,.08);--cb-on-dock:#e8eef1;--cb-ocean:#2a5845;
  --cb-c1:#8fd1ad;--cb-c2:#c9e8d3;--cb-c3:#a6d36f;--cb-c4:#f0a576;--cb-c5:#e7c159;
  --cb-hatch:rgba(150,215,175,.26);--cb-hatch-bg:rgba(150,215,175,.06);
  --cb-heat-0:#151d18;--cb-heat-1:#1d3a2b;--cb-heat-2:#295c43;--cb-heat-3:#3f8d64;--cb-heat-4:#8fd1ad;
  --cb-sea:#8fd1ad;--cb-sea-soft:rgba(143,209,173,.15);
}
.cb *,.cb *::before,.cb *::after{box-sizing:border-box}
.cb button{cursor:pointer}
.cb :focus-visible{outline:2px solid var(--cb-text);outline-offset:2px}
.cb ::selection{background:var(--cb-sky);color:#232142}
.cb-muted{color:var(--cb-muted)}.cb-faint{color:var(--cb-faint)}
.cb-pane{position:relative;min-width:0;border-radius:22px;background:var(--cb-glass);box-shadow:inset 0 0 0 1px var(--cb-rim),var(--cb-shadow);backdrop-filter:blur(16px)}
.cb-float{background:var(--cb-float);box-shadow:var(--cb-shadow-pop),inset 0 0 0 1px var(--cb-line)}
.cb-well{background:var(--cb-well)}
.cb .cb-btn{display:inline-flex;align-items:center;justify-content:center;gap:7px;height:40px;padding:0 16px;border:0;border-radius:999px;background:var(--cb-glass-2);box-shadow:inset 0 0 0 1px var(--cb-line-2);color:var(--cb-text);font-weight:600;font-size:13.5px;white-space:nowrap;transition:background-color .2s,color .2s,opacity .2s}
.cb .cb-btn:hover:not(:disabled){background:var(--cb-glass-3)}
.cb .cb-btn-ink{background:var(--cb-pill);color:var(--cb-on-pill);box-shadow:none}
.cb .cb-btn-ink:hover:not(:disabled){background:color-mix(in srgb,var(--cb-pill) 84%,var(--cb-primary))}
.cb .cb-btn-primary{background:var(--cb-primary);color:#fff;box-shadow:0 8px 20px -8px color-mix(in srgb,var(--cb-primary) 55%,transparent)}
.cb .cb-btn-primary:hover:not(:disabled){background:color-mix(in srgb,var(--cb-primary) 86%,#000)}
.cb[data-theme="dark"] .cb-btn-primary{color:var(--cb-on-pill)}
.cb[data-theme="dark"] .cb-btn-primary:hover:not(:disabled){background:color-mix(in srgb,var(--cb-primary) 88%,#fff)}
.cb .cb-btn-ghost{background:transparent;box-shadow:none;color:var(--cb-muted)}
.cb .cb-btn-ghost:hover:not(:disabled){background:var(--cb-well);color:var(--cb-text)}
.cb .cb-btn-danger{background:var(--cb-down-soft);color:var(--cb-down);box-shadow:none}
.cb .cb-btn-danger:hover:not(:disabled){background:var(--cb-down);color:#fff}
.cb .cb-btn-sm{height:34px;padding:0 13px;font-size:12.5px}
.cb .cb-btn:disabled{opacity:.45;cursor:not-allowed}
.cb .cb-input{width:100%;height:40px;padding:0 14px;border:0;border-radius:14px;background-color:var(--cb-glass-2);box-shadow:inset 0 0 0 1px var(--cb-line-2);color:var(--cb-text);font:inherit;transition:box-shadow .2s}
.cb select.cb-input{padding-right:34px}
.cb .cb-input.cb-input-pill{border-radius:999px}
.cb .cb-input.cb-input-search{padding-left:36px}
.cb .cb-input.cb-input-auto{width:auto}
.cb .cb-textarea{width:100%;padding:10px 14px;border:0;border-radius:14px;background-color:var(--cb-glass-2);box-shadow:inset 0 0 0 1px var(--cb-line-2);color:var(--cb-text);font:inherit;transition:box-shadow .2s;resize:vertical}
.cb .cb-input::placeholder,.cb .cb-textarea::placeholder{color:var(--cb-faint)}
.cb .cb-input:focus,.cb .cb-textarea:focus{outline:none;box-shadow:inset 0 0 0 1.5px var(--cb-primary)}
.cb-av{display:inline-grid;place-items:center;flex:none;border-radius:50%;font-weight:700;letter-spacing:.02em;
  background:hsl(var(--h) calc(62% * var(--cb-sat)) 88%);color:hsl(var(--h) calc(45% * var(--cb-sat)) 24%)}
.cb[data-theme="dark"] .cb-av{background:hsl(var(--h) calc(32% * var(--cb-sat)) 28%);color:hsl(var(--h) calc(80% * var(--cb-sat)) 88%)}
.cb-thumb{display:inline-grid;place-items:center;flex:none;font-weight:700;
  background:hsl(var(--h) calc(52% * var(--cb-sat)) 85%);color:hsl(var(--h) calc(42% * var(--cb-sat)) 24%)}
.cb[data-theme="dark"] .cb-thumb{background:hsl(var(--h) calc(30% * var(--cb-sat)) 28%);color:hsl(var(--h) calc(75% * var(--cb-sat)) 88%)}
.cb-delta{display:inline-flex;align-items:center;gap:2px;height:20px;padding:0 7px 0 5px;border-radius:999px;background:var(--cb-up-soft);color:var(--cb-up);font-size:11px;font-weight:700}
.cb-delta.is-down{background:var(--cb-down-soft);color:var(--cb-down)}
.cb-delta.is-down svg{transform:rotate(180deg)}
.cb-tile{
  --cb-text:#232142;--cb-muted:rgba(35,33,66,.78);--cb-faint:rgba(35,33,66,.7);
  --cb-well:rgba(35,33,66,.08);--cb-line:rgba(35,33,66,.12);--cb-line-2:rgba(35,33,66,.2);
  --cb-surface:rgba(255,255,255,.72);--cb-up:#1b5e4a;--cb-up-soft:rgba(255,255,255,.55);--cb-down:#8f3220;--cb-down-soft:rgba(255,255,255,.55);
  --cb-primary:#232142;--cb-primary-ink:#232142;--cb-c1:#232142;--cb-c2:rgba(35,33,66,.32);--cb-c3:#232142;--cb-rim:rgba(255,255,255,.45);
  color:var(--cb-text);border-radius:22px;
}
.cb-sky{background:var(--cb-sky)}.cb-mint{background:var(--cb-mint)}.cb-lemon{background:var(--cb-lemon)}.cb-coral{background:var(--cb-coral)}
.cb-ocean,.cb[data-palette="mono"]:not([data-theme="dark"]) .cb-sky{
  --cb-text:#f3f7f8;--cb-muted:rgba(243,247,248,.78);--cb-faint:rgba(243,247,248,.7);
  --cb-well:rgba(255,255,255,.12);--cb-line:rgba(255,255,255,.14);--cb-line-2:rgba(255,255,255,.24);
  --cb-surface:var(--cb-ocean);--cb-up:#8fe3c4;--cb-up-soft:rgba(143,227,196,.16);--cb-down:#ffb3a1;--cb-down-soft:rgba(255,179,161,.16);
  --cb-primary:#f3f7f8;--cb-primary-ink:#f3f7f8;--cb-c1:var(--cb-oc-1);--cb-c2:var(--cb-oc-2);--cb-c4:var(--cb-oc-3);--cb-rim:rgba(255,255,255,.1);
  color:var(--cb-text);
}
.cb-ocean{background:var(--cb-ocean);border-radius:22px}
.cb-hatch{background:repeating-linear-gradient(-45deg,var(--cb-hatch) 0 2px,transparent 2px 7px),var(--cb-hatch-bg)}
.cb-lens{background:linear-gradient(180deg,var(--cb-primary-2),var(--cb-primary) 40%,var(--cb-primary-ink));box-shadow:inset 0 1px 0 rgba(255,255,255,.35)}
.cb-tip{background:var(--cb-pill);color:var(--cb-on-pill);box-shadow:var(--cb-shadow-pop)}
.cb-tip .is-up{color:#5ee6b4}.cb-tip .is-down{color:#ff9ea2}
.cb[data-theme="dark"] .cb-tip .is-up{color:#08775a}.cb[data-theme="dark"] .cb-tip .is-down{color:#c22d34}
.cb-mesh i{position:absolute;border-radius:50%;filter:blur(60px);opacity:.95}
.cb-mesh i:nth-child(1){width:62vmax;height:62vmax;left:-18vmax;top:-24vmax;background:radial-gradient(closest-side,var(--cb-mesh-a),transparent);animation:cb-drift-a 26s ease-in-out infinite alternate}
.cb-mesh i:nth-child(2){width:70vmax;height:70vmax;right:-24vmax;bottom:-30vmax;background:radial-gradient(closest-side,var(--cb-mesh-b),transparent);animation:cb-drift-b 32s ease-in-out infinite alternate}
.cb-mesh i:nth-child(3){width:46vmax;height:46vmax;right:8vmax;top:-16vmax;background:radial-gradient(closest-side,var(--cb-mesh-c),transparent);animation:cb-drift-c 22s ease-in-out infinite alternate}
@keyframes cb-drift-a{to{transform:translate3d(8vmax,6vmax,0) scale(1.08)}}
@keyframes cb-drift-b{to{transform:translate3d(-7vmax,-5vmax,0) scale(1.1)}}
@keyframes cb-drift-c{to{transform:translate3d(-6vmax,7vmax,0) scale(.92)}}
.cb-ping::after{content:'';position:absolute;inset:-4px;border-radius:50%;border:1.5px solid currentColor;opacity:0;animation:cb-ping 2.2s cubic-bezier(.2,.6,.3,1) infinite}
@keyframes cb-ping{0%{transform:scale(.4);opacity:.9}80%,100%{transform:scale(1.5);opacity:0}}
.cb-dock-btn{position:relative;display:grid;place-items:center;width:44px;height:44px;border-radius:50%;opacity:.74;transition:opacity .2s,background-color .2s}
.cb-dock-btn:hover,.cb-dock-btn:focus-visible,.cb-dock-btn[aria-current="page"],.cb-dock-btn[aria-expanded="true"]{opacity:1;background:rgba(255,255,255,.13)}
.cb-dock-btn:focus-visible{outline-color:var(--cb-on-dock)}
.cb-dock-btn[aria-current="page"]::after{content:'';position:absolute;right:3px;top:50%;width:5px;height:5px;margin-top:-2.5px;border-radius:50%;background:var(--cb-mint)}
.cb[data-palette="mono"]:not([data-theme="dark"]) .cb-dock-btn[aria-current="page"]::after{background:#fff}
.cb-tipr{position:absolute;left:calc(100% + 14px);top:50%;translate:0 -50%;padding:6px 10px;border-radius:10px;background:var(--cb-float);color:var(--cb-text);box-shadow:var(--cb-shadow-pop);font-size:12.5px;font-weight:600;white-space:nowrap;pointer-events:none;opacity:0;transition:opacity .18s}
.cb-dock-btn:hover:not([aria-current="page"]) .cb-tipr,.cb-dock-btn:focus-visible:not([aria-current="page"]) .cb-tipr{opacity:1}
@media (max-width:1023.98px){
  .cb-dock-btn.cb-dock-lg{display:none}
  .cb-dock-btn[aria-current="page"]::after{right:auto;left:50%;top:auto;bottom:3px;margin:0 0 0 -2.5px}
  .cb-tipr{display:none}
}
@media (min-width:1024px){
  .cb-dock-btn.cb-dock-mob{display:none}
}
@media (max-width:639.98px){
  .cb .cb-btn.cb-btn-sm-up{display:none}
}
@media (max-width:479.98px){
  .cb-dock-btn{width:38px;height:38px}
}
.cb-scroll{scrollbar-width:thin;scrollbar-color:var(--cb-line-2) transparent}
.cb-noscroll{scrollbar-width:none}.cb-noscroll::-webkit-scrollbar{display:none}
.cb-row{transition:background-color .15s}
.cb-row:hover{background:var(--cb-surface-2)}
@media (prefers-reduced-motion:reduce){.cb-mesh i,.cb-ping::after{animation:none}}
::view-transition-old(root),::view-transition-new(root){animation:none;mix-blend-mode:normal}
`;

/* =========================================================================
   Small pieces
   ========================================================================= */
function Logo({ className = "" }: { className?: string }) {
  return (
    <svg viewBox="0 0 32 32" className={className} fill="none" aria-hidden="true">
      <ellipse cx="11" cy="8.5" rx="2.4" ry="3.2" fill="currentColor" />
      <ellipse cx="21" cy="8.5" rx="2.4" ry="3.2" fill="currentColor" />
      <ellipse cx="7" cy="14" rx="2" ry="2.8" fill="currentColor" />
      <ellipse cx="25" cy="14" rx="2" ry="2.8" fill="currentColor" />
      <path d="M8 20.5c0-4.14 3.58-7.5 8-7.5s8 3.36 8 7.5c0 2.4-3.58 4.5-8 4.5s-8-2.1-8-4.5z" fill="currentColor" />
    </svg>
  );
}

function Avatar({ initials, hue, size = 36, ring = false }: { initials: string; hue: number; size?: number; ring?: boolean }) {
  return (
    <span
      className="cb-av"
      style={{
        ["--h" as string]: String(hue),
        width: size,
        height: size,
        fontSize: size <= 28 ? 11 : 12,
        boxShadow: ring ? "0 0 0 2px var(--cb-bg)" : undefined,
      } as CSSProperties}
      aria-hidden="true"
    >
      {initials}
    </span>
  );
}

function Count({
  value,
  format,
  duration = 1.0,
  delay = 0,
  className,
}: {
  value: number;
  format: (n: number) => string;
  duration?: number;
  delay?: number;
  className?: string;
}) {
  const reduce = useReducedMotion();
  const mv = useMotionValue(0);
  const text = useTransform(mv, (v) => format(v));
  useEffect(() => {
    if (reduce) {
      mv.set(value);
      return;
    }
    const c = animate(mv, value, { duration, delay, ease: [0.33, 1, 0.68, 1] });
    return () => c.stop();
  }, [value, duration, delay, reduce, mv]);
  return <motion.span className={className}>{text}</motion.span>;
}

function Delta({ v }: { v: number }) {
  const down = v < 0;
  const txt = `${Math.abs(v * 100).toFixed(1)}%`;
  return (
    <span className={`cb-delta ${down ? "is-down" : ""}`}>
      <ArrowUp size={12} strokeWidth={2.4} aria-hidden="true" />
      <span className="sr-only">{down ? "turun " : "naik "}</span>
      {txt}
    </span>
  );
}

function InfoDot({ text }: { text: string }) {
  return (
    <span className="cb-faint inline-grid place-items-center rounded-full" tabIndex={0} role="note" aria-label={text} title={text}>
      <Info size={14} aria-hidden="true" />
    </span>
  );
}

function Segmented<T extends string>({
  items,
  value,
  onChange,
  label,
  small = false,
  tabs = false,
  counts,
}: {
  items: { id: T; label: string }[];
  value: T;
  onChange: (v: T) => void;
  label: string;
  small?: boolean;
  tabs?: boolean;
  counts?: Partial<Record<T, number>>;
}) {
  const i = Math.max(0, items.findIndex((x) => x.id === value));
  const onKey = (e: ReactKeyboardEvent<HTMLDivElement>) => {
    if (e.key !== "ArrowRight" && e.key !== "ArrowLeft") return;
    e.preventDefault();
    const n = (i + (e.key === "ArrowRight" ? 1 : items.length - 1)) % items.length;
    const next = items[n];
    if (!next) return;
    onChange(next.id);
    e.currentTarget.querySelectorAll("button")[n]?.focus();
  };
  return (
    <div
      role={tabs ? "tablist" : "group"}
      aria-label={label}
      onKeyDown={onKey}
      className="cb-well relative inline-grid auto-cols-fr grid-flow-col rounded-full p-[3px]"
    >
      <span className="pointer-events-none absolute inset-y-[3px] left-[3px]" style={{ width: `calc((100% - 6px) / ${items.length})` }} aria-hidden="true">
        <motion.span
          className="block h-full rounded-full bg-[var(--cb-glass-3)] shadow-[0_2px_8px_rgba(20,40,56,.1)] [.cb[data-theme=dark]_&]:bg-white/15"
          initial={false}
          animate={{ x: `${i * 100}%` }}
          transition={{ duration: 0.5, ease: EXPO }}
        />
      </span>
      {items.map((it) => {
        const on = it.id === value;
        const n = counts?.[it.id];
        return (
          <button
            key={it.id}
            type="button"
            role={tabs ? "tab" : undefined}
            aria-selected={tabs ? on : undefined}
            aria-pressed={tabs ? undefined : on}
            tabIndex={tabs && !on ? -1 : 0}
            onClick={() => onChange(it.id)}
            className={`relative z-[1] inline-flex items-center justify-center gap-1.5 whitespace-nowrap rounded-full font-semibold transition-colors ${small ? "h-7 px-[11px] text-xs" : "h-8 px-3.5 text-[12.5px]"} ${on ? "" : "cb-muted hover:text-[var(--cb-text)]"}`}
          >
            {it.label}
            {n !== undefined && (
              <span className={`min-w-5 rounded-full px-1.5 text-center text-[11px] font-semibold leading-[18px] transition-colors ${on ? "bg-[var(--cb-primary-soft)] text-[var(--cb-primary-ink)]" : "cb-well cb-faint"}`}>{n}</span>
            )}
          </button>
        );
      })}
    </div>
  );
}

interface PillItem<T extends string> {
  id: T;
  label: string;
  count?: number;
  trail?: ReactNode;
  attrs?: ButtonHTMLAttributes<HTMLButtonElement>;
  current?: boolean;
}

function PillTabs<T extends string>({
  items,
  value,
  onSelect,
  label,
  variant,
}: {
  items: PillItem<T>[];
  value: T | null;
  onSelect: (v: T) => void;
  label: string;
  variant: "ink" | "glass";
}) {
  const track = useRef<HTMLDivElement>(null);
  const l = useMotionValue(0);
  const r = useMotionValue(0);
  const t = useMotionValue(0);
  const b = useMotionValue(0);
  const op = useMotionValue(0);
  const clip = useTransform([l, r, t, b], ([a, c, d, e]) => `inset(${d}px ${c}px ${e}px ${a}px round 999px)`);
  const prev = useRef<[number, number] | null>(null);
  const reduce = useReducedMotion();

  const place = useCallback(
    (animated: boolean) => {
      const box = track.current;
      if (!box) return;
      const el = value ? box.querySelector<HTMLElement>(`[data-tab="${value}"]`) : null;
      if (!el || !el.offsetWidth) {
        animate(op, 0, { duration: 0.2 });
        prev.current = null;
        return;
      }
      const W = box.scrollWidth;
      const H = box.offsetHeight;
      const L0 = el.offsetLeft;
      const R0 = W - (el.offsetLeft + el.offsetWidth);
      t.set(el.offsetTop);
      b.set(H - (el.offsetTop + el.offsetHeight));
      const p = prev.current;
      prev.current = [L0, R0];
      if (!animated || reduce || !p) {
        l.set(L0);
        r.set(R0);
        animate(op, 1, { duration: p || !animated ? 0 : 0.25 });
        return;
      }
      animate(op, 1, { duration: 0.2 });
      const right = L0 > p[0];
      animate(l, L0, { duration: right ? 0.55 : 0.36, ease: right ? IN_OUT : [0.22, 1, 0.36, 1] });
      animate(r, R0, { duration: right ? 0.36 : 0.55, ease: right ? [0.22, 1, 0.36, 1] : IN_OUT });
    },
    [value, reduce, l, r, t, b, op],
  );

  useLayoutEffect(() => {
    place(true);
  }, [place]);

  useEffect(() => {
    const box = track.current;
    if (!box) return;
    const ro = new ResizeObserver(() => place(false));
    ro.observe(box);
    return () => ro.disconnect();
  }, [place]);

  const ink = variant === "ink";
  const labelRow = (copy: boolean) =>
    items.map((it) => {
      const on = it.id === value;
      const inner = (
        <>
          {it.label}
          {it.count !== undefined && it.count > 0 ? (
            <span className={`min-w-5 rounded-full px-1.5 text-center text-[11px] font-bold leading-4 ${copy ? (ink ? "bg-white/20 [.cb[data-theme=dark]_&]:bg-black/15" : "cb-well") : "cb-well"}`}>
              {it.count}
            </span>
          ) : null}
          {it.trail}
        </>
      );
      const cls = `inline-flex items-center gap-1.5 whitespace-nowrap rounded-full font-semibold ${ink ? "px-4 py-2.5 text-[13.5px]" : "px-[15px] py-2 text-[13.5px]"}`;
      return copy ? (
        <span key={it.id} className={cls}>
          {inner}
        </span>
      ) : (
        <button
          key={it.id}
          type="button"
          data-tab={it.id}
          aria-current={(it.current ?? on) ? "page" : undefined}
          {...it.attrs}
          onClick={() => onSelect(it.id)}
          className={`${cls} relative z-[1] transition-colors ${ink ? (on ? "" : "hover:bg-[var(--cb-well)]") : on ? "" : "cb-muted hover:text-[var(--cb-text)]"}`}
        >
          {inner}
        </button>
      );
    });

  return (
    <nav
      aria-label={label}
      className={`cb-noscroll min-w-0 max-w-full overflow-x-auto rounded-full ${ink ? "bg-[var(--cb-glass)] shadow-[inset_0_0_0_1px_var(--cb-rim)]" : "bg-[var(--cb-glass)] shadow-[inset_0_0_0_1px_var(--cb-rim),var(--cb-shadow)] backdrop-blur-md"}`}
    >
      <div ref={track} className="relative flex w-max gap-0.5 p-1">
        {labelRow(false)}
        <motion.span
          aria-hidden="true"
          className={`pointer-events-none absolute inset-0 z-[2] flex gap-0.5 p-1 ${ink ? "bg-[var(--cb-pill)] text-[var(--cb-on-pill)]" : "bg-[var(--cb-glass-3)] [.cb[data-theme=dark]_&]:bg-white/15"}`}
          style={{ clipPath: clip, opacity: op }}
        >
          {labelRow(true)}
        </motion.span>
      </div>
    </nav>
  );
}

function RiseTitle({ text }: { text: string }) {
  const words = text.split(" ");
  let n = 0;
  return (
    <h1 aria-label={text} className="whitespace-nowrap text-[28px] font-semibold leading-[1.04] tracking-[-0.025em] lg:text-[clamp(28px,2.4vw,36px)]">
      {words.map((w, wi) => (
        <span key={`${text}-${wi}`} aria-hidden="true">
          <span className="inline-block overflow-hidden pb-[.08em] align-top -mb-[.08em]">
            {[...w].map((c, ci) => {
              const d = n++ * 0.02;
              return (
                <motion.span key={ci} className="inline-block" initial={{ y: "110%" }} animate={{ y: 0 }} transition={{ duration: 0.8, ease: EXPO, delay: d }}>
                  {c}
                </motion.span>
              );
            })}
          </span>
          {wi < words.length - 1 ? " " : null}
        </span>
      ))}
    </h1>
  );
}

function Odometer({ value }: { value: number }) {
  const s = num(value);
  return (
    <span className="inline-flex h-[1.3em] overflow-hidden leading-[1.3]" aria-hidden="true">
      {[...s].map((ch, i) =>
        /\d/.test(ch) ? (
          <span key={s.length - i} className="inline-block h-[1.3em] w-[.6em] overflow-hidden text-center">
            <motion.span className="flex flex-col" initial={false} animate={{ y: `${-Number(ch) * 1.3}em` }} transition={{ duration: 0.9, ease: EXPO }}>
              {"0123456789".split("").map((d) => (
                <span key={d} className="h-[1.3em]">
                  {d}
                </span>
              ))}
            </motion.span>
          </span>
        ) : (
          <span key={`s${s.length - i}`}>{ch}</span>
        ),
      )}
    </span>
  );
}

function Land({ i = 0, className = "", children, as = "section", label }: { i?: number; className?: string; children: ReactNode; as?: "section" | "div"; label?: string }) {
  const Comp = as === "section" ? motion.section : motion.div;
  return (
    <Comp
      aria-label={label}
      className={className}
      initial={{ opacity: 0, y: 26, scale: 0.985 }}
      animate={{ opacity: 1, y: 0, scale: 1 }}
      transition={{ duration: 0.9, ease: EXPO, delay: 0.05 + i * 0.07 }}
    >
      {children}
    </Comp>
  );
}

function useSize<T extends HTMLElement>() {
  const ref = useRef<T>(null);
  const [size, setSize] = useState({ w: 0, h: 0 });
  useEffect(() => {
    const el = ref.current;
    if (!el) return;
    const ro = new ResizeObserver(([e]) => {
      if (e) setSize({ w: e.contentRect.width, h: e.contentRect.height });
    });
    ro.observe(el);
    return () => ro.disconnect();
  }, []);
  return [ref, size] as const;
}

/* =========================================================================
   POS Kasir View
   ========================================================================= */
interface CartItem {
  product: WorkspaceProduct;
  qty: number;
}

function PosView({
  products,
  categories,
  paymentMethods,
  cashierName,
  checkoutUrl,
  preselectedProductId,
  onClearPreselect,
  onOrderCreated,
  toast,
}: {
  products: WorkspaceProduct[];
  categories: string[];
  paymentMethods: string[];
  cashierName: string;
  checkoutUrl: string;
  preselectedProductId: number | null;
  onClearPreselect: () => void;
  onOrderCreated: (order: WorkspaceOrder, dashboard: AdminBootstrapData) => void;
  toast: (t: string) => void;
}) {
  const [q, setQ] = useState("");
  const [activeCategory, setActiveCategory] = useState<string>("");
  const [cart, setCart] = useState<Record<number, number>>({});
  const [customerName, setCustomerName] = useState("");
  const [notes, setNotes] = useState("");
  const [paymentMethod, setPaymentMethod] = useState<string>(paymentMethods[0] ?? "Tunai");
  const [paidInput, setPaidInput] = useState<string>("0");
  const [errorMsg, setErrorMsg] = useState<string | null>(null);
  const [submitting, setSubmitting] = useState(false);

  const productMap = useMemo(() => new Map(products.map((p) => [p.id, p])), [products]);

  const addProduct = useCallback(
    (product: WorkspaceProduct) => {
      setErrorMsg(null);
      if (product.stock <= 0) {
        toast(`Stok "${product.name}" sedang habis.`);
        return;
      }
      setCart((prev) => {
        const cur = prev[product.id] ?? 0;
        if (cur >= product.stock) {
          toast(`Stok "${product.name}" maksimal ${product.stock}.`);
          return prev;
        }
        return { ...prev, [product.id]: cur + 1 };
      });
    },
    [toast],
  );

  useEffect(() => {
    if (preselectedProductId === null) return;
    const p = productMap.get(preselectedProductId);
    if (p) addProduct(p);
    onClearPreselect();
  }, [preselectedProductId, productMap, addProduct, onClearPreselect]);

  const filteredProducts = useMemo(() => {
    const query = q.trim().toLowerCase();
    return products.filter((p) => {
      const matchCat = !activeCategory || p.category === activeCategory;
      const matchQuery = !query || p.name.toLowerCase().includes(query) || p.category.toLowerCase().includes(query);
      return matchCat && matchQuery;
    });
  }, [products, q, activeCategory]);

  const cartItems: CartItem[] = useMemo(() => {
    return Object.entries(cart)
      .map(([id, qty]) => {
        const product = productMap.get(Number(id));
        return product && qty > 0 ? { product, qty } : null;
      })
      .filter((x): x is CartItem => x !== null);
  }, [cart, productMap]);

  const totalAmount = useMemo(() => cartItems.reduce((sum, item) => sum + item.product.price * item.qty, 0), [cartItems]);
  const totalQty = useMemo(() => cartItems.reduce((sum, item) => sum + item.qty, 0), [cartItems]);

  useEffect(() => {
    if (paymentMethod !== "Tunai") {
      setPaidInput(String(totalAmount));
    }
  }, [paymentMethod, totalAmount]);

  const paidAmount = Math.max(0, parseInt(paidInput || "0", 10) || 0);
  const diff = paidAmount - totalAmount;
  const canSubmit = cartItems.length > 0 && paidAmount >= totalAmount && !submitting;

  const changeQty = (id: number, delta: number) => {
    setErrorMsg(null);
    const p = productMap.get(id);
    if (!p) return;
    setCart((prev) => {
      const nextQty = (prev[id] ?? 0) + delta;
      if (nextQty <= 0) {
        const copy = { ...prev };
        delete copy[id];
        return copy;
      }
      if (nextQty > p.stock) {
        toast(`Stok "${p.name}" tersisa ${p.stock}.`);
        return prev;
      }
      return { ...prev, [id]: nextQty };
    });
  };

  const handleCheckout = async (e: FormEvent) => {
    e.preventDefault();
    setErrorMsg(null);

    if (cartItems.length === 0) {
      setErrorMsg("Keranjang masih kosong. Pilih minimal 1 produk.");
      return;
    }
    if (paidAmount < totalAmount) {
      setErrorMsg(`Nominal pembayaran kurang dari total (${money(totalAmount)}).`);
      return;
    }

    setSubmitting(true);
    try {
      const res = await fetch(checkoutUrl, {
        method: "POST",
        headers: {
          "Content-Type": "application/json",
          Accept: "application/json",
          "X-CSRF-TOKEN": getCsrfToken(),
        },
        body: JSON.stringify({
          customer_name: customerName.trim() || null,
          notes: notes.trim() || null,
          payment_method: paymentMethod,
          paid_amount: paidAmount,
          items: cartItems.map((it) => ({ product_id: it.product.id, quantity: it.qty })),
        }),
      });

      const body = await res.json();
      if (!res.ok) {
        const firstErr =
          body?.errors && typeof body.errors === "object"
            ? Object.values(body.errors).flat()[0]
            : null;
        throw new Error(String(firstErr || body?.message || "Gagal memproses transaksi."));
      }

      setCart({});
      setCustomerName("");
      setNotes("");
      setPaidInput("0");
      onOrderCreated(body.transaction as WorkspaceOrder, body.dashboard as AdminBootstrapData);
    } catch (err) {
      const msg = err instanceof Error ? err.message : "Terjadi kesalahan saat menyimpan transaksi.";
      setErrorMsg(msg);
      toast(msg);
    } finally {
      setSubmitting(false);
    }
  };

  return (
    <div className="grid grid-cols-1 items-start gap-4 xl:grid-cols-12">
      <Land i={0} className="cb-pane grid gap-4 p-4 sm:p-5 xl:col-span-7" label="Katalog produk kasir">
        <div className="flex flex-wrap items-center justify-between gap-3">
          <div>
            <h2 className="text-[16px] font-semibold">Katalog Produk</h2>
            <p className="cb-faint text-xs">Klik kartu produk untuk masuk ke keranjang belanja</p>
          </div>
          <label className="relative w-full sm:w-64">
            <span className="sr-only">Cari produk</span>
            <Search size={16} className="cb-faint pointer-events-none absolute left-3 top-1/2 -translate-y-1/2" aria-hidden="true" />
            <input
              id="pos-product-search"
              name="pos_search"
              type="search"
              className="cb-input cb-input-pill cb-input-search"
              placeholder="Cari produk atau kategori..."
              value={q}
              onChange={(e) => setQ(e.target.value)}
            />
          </label>
        </div>

        <div className="cb-noscroll -mx-1 flex gap-1.5 overflow-x-auto px-1 pb-0.5 sm:mx-0 sm:flex-wrap sm:overflow-visible sm:px-0" role="group" aria-label="Filter kategori">
          <button
            type="button"
            aria-pressed={activeCategory === ""}
            onClick={() => setActiveCategory("")}
            className={`h-8 whitespace-nowrap rounded-full px-3 text-xs font-semibold transition-colors ${activeCategory === "" ? "bg-[var(--cb-pill)] text-[var(--cb-on-pill)]" : "cb-muted bg-[var(--cb-glass-2)] shadow-[inset_0_0_0_1px_var(--cb-line)] hover:text-[var(--cb-text)]"}`}
          >
            Semua ({products.length})
          </button>
          {categories.map((cat) => (
            <button
              key={cat}
              type="button"
              aria-pressed={activeCategory === cat}
              onClick={() => setActiveCategory(cat)}
              className={`h-8 whitespace-nowrap rounded-full px-3 text-xs font-semibold transition-colors ${activeCategory === cat ? "bg-[var(--cb-pill)] text-[var(--cb-on-pill)]" : "cb-muted bg-[var(--cb-glass-2)] shadow-[inset_0_0_0_1px_var(--cb-line)] hover:text-[var(--cb-text)]"}`}
            >
              {cat}
            </button>
          ))}
        </div>

        <div className="cb-scroll grid max-h-[60vh] grid-cols-1 gap-2.5 overflow-y-auto pr-1 sm:grid-cols-2">
          {filteredProducts.map((product) => {
            const inCart = cart[product.id] ?? 0;
            const outOfStock = product.stock <= 0;
            const lowStock = !outOfStock && product.stock <= LOW_STOCK_LIMIT;
            return (
              <button
                key={product.id}
                type="button"
                disabled={outOfStock}
                onClick={() => addProduct(product)}
                className={`cb-row group relative flex flex-col justify-between gap-2.5 rounded-[18px] bg-[var(--cb-glass-2)] p-3.5 text-left shadow-[inset_0_0_0_1px_var(--cb-line)] transition ${outOfStock ? "cursor-not-allowed opacity-55" : "hover:shadow-[inset_0_0_0_1.5px_var(--cb-primary)]"}`}
              >
                <div className="flex items-start justify-between gap-2">
                  <span className="cb-well cb-muted rounded-full px-2.5 py-0.5 text-[11px] font-semibold">{product.category}</span>
                  <span
                    className="rounded-full px-2 py-0.5 text-[11px] font-bold"
                    style={{
                      background: outOfStock ? "var(--cb-down-soft)" : lowStock ? "var(--cb-warn-soft)" : "var(--cb-up-soft)",
                      color: outOfStock ? "var(--cb-down)" : lowStock ? "var(--cb-warn)" : "var(--cb-up)",
                    }}
                  >
                    {outOfStock ? "Habis" : `Stok ${product.stock}`}
                  </span>
                </div>

                <div className="flex items-center gap-2.5">
                  <span className="cb-thumb h-10 w-10 rounded-xl text-xs" style={{ ["--h" as string]: String(product.hue) } as CSSProperties} aria-hidden="true">
                    {initialsOf(product.name)}
                  </span>
                  <div className="min-w-0 flex-1">
                    <b className="line-clamp-2 block text-[13.5px] font-semibold leading-snug">{product.name}</b>
                  </div>
                </div>

                <div className="flex items-center justify-between gap-2 border-t border-[var(--cb-line)] pt-2">
                  <b className="text-[14px] font-bold text-[var(--cb-primary-ink)]">{money(product.price)}</b>
                  <span className="inline-flex items-center gap-1 rounded-full bg-[var(--cb-pill)] px-2.5 py-1 text-[11px] font-semibold text-[var(--cb-on-pill)]">
                    {inCart > 0 ? `+ Tambah (${inCart})` : outOfStock ? "Habis" : "+ Tambah"}
                  </span>
                </div>
              </button>
            );
          })}

          {filteredProducts.length === 0 && (
            <div className="cb-faint col-span-full py-12 text-center text-sm">
              Tidak ada produk yang cocok dengan pencarianmu.
            </div>
          )}
        </div>
      </Land>

      <Land i={1} className="cb-pane grid gap-4 p-4 sm:p-5 xl:sticky xl:top-4 xl:col-span-5" label="Keranjang transaksi">
        <header className="flex items-center justify-between border-b border-[var(--cb-line)] pb-3">
          <div>
            <h2 className="text-[16px] font-semibold">Keranjang Transaksi</h2>
            <p className="cb-faint text-xs">Petugas aktif: {cashierName} · {totalQty} item</p>
          </div>
          {cartItems.length > 0 && (
            <button
              type="button"
              className="cb-btn cb-btn-ghost cb-btn-sm text-[var(--cb-down)]"
              onClick={() => {
                setCart({});
                setPaidInput("0");
                setErrorMsg(null);
              }}
            >
              <Trash2 size={14} aria-hidden="true" />
              Kosongkan
            </button>
          )}
        </header>

        {errorMsg && (
          <div role="alert" className="rounded-2xl px-3.5 py-2.5 text-xs font-semibold" style={{ background: "var(--cb-down-soft)", color: "var(--cb-down)" }}>
            {errorMsg}
          </div>
        )}

        <div className="cb-scroll max-h-60 space-y-2 overflow-y-auto pr-0.5">
          {cartItems.length === 0 ? (
            <div className="cb-well rounded-2xl border border-dashed border-[var(--cb-line-2)] px-4 py-8 text-center text-[13px] cb-faint">
              Keranjang masih kosong. Klik produk di sebelah kiri untuk memulai transaksi.
            </div>
          ) : (
            <AnimatePresence initial={false}>
              {cartItems.map(({ product, qty }) => (
                <motion.div
                  key={product.id}
                  layout
                  initial={{ opacity: 0, y: 6 }}
                  animate={{ opacity: 1, y: 0 }}
                  exit={{ opacity: 0, scale: 0.96 }}
                  transition={{ duration: 0.25 }}
                  className="flex items-center gap-2.5 rounded-2xl bg-[var(--cb-glass-2)] p-2.5 shadow-[inset_0_0_0_1px_var(--cb-line)]"
                >
                  <div className="min-w-0 flex-1">
                    <b className="block truncate text-[13px] font-semibold">{product.name}</b>
                    <small className="cb-faint text-xs">
                      {money(product.price)} × {qty} = <span className="font-semibold text-[var(--cb-text)]">{money(product.price * qty)}</span>
                    </small>
                  </div>
                  <div className="flex items-center gap-1">
                    <button
                      type="button"
                      aria-label={`Kurangi ${product.name}`}
                      onClick={() => changeQty(product.id, -1)}
                      className="cb-well grid h-7 w-7 place-items-center rounded-full hover:bg-[var(--cb-line-2)]"
                    >
                      <Minus size={13} aria-hidden="true" />
                    </button>
                    <span className="w-6 text-center text-xs font-bold">{qty}</span>
                    <button
                      type="button"
                      aria-label={`Tambah ${product.name}`}
                      disabled={qty >= product.stock}
                      onClick={() => changeQty(product.id, 1)}
                      className="cb-well grid h-7 w-7 place-items-center rounded-full hover:bg-[var(--cb-line-2)] disabled:opacity-40"
                    >
                      <Plus size={13} aria-hidden="true" />
                    </button>
                  </div>
                </motion.div>
              ))}
            </AnimatePresence>
          )}
        </div>

        <form onSubmit={handleCheckout} className="grid gap-3 border-t border-[var(--cb-line)] pt-3">
          <div className="grid gap-2.5 sm:grid-cols-2">
            <label className="grid gap-1">
              <span className="cb-muted text-xs font-semibold">Nama Pembeli (Opsional)</span>
              <input
                id="pos-customer-name"
                name="customer_name"
                className="cb-input"
                placeholder="Umum / Walk-in"
                value={customerName}
                onChange={(e) => setCustomerName(e.target.value)}
                maxLength={120}
              />
            </label>
            <label className="grid gap-1">
              <span className="cb-muted text-xs font-semibold">Catatan (Opsional)</span>
              <input
                id="pos-notes"
                name="notes"
                className="cb-input"
                placeholder="Catatan singkat"
                value={notes}
                onChange={(e) => setNotes(e.target.value)}
                maxLength={255}
              />
            </label>
          </div>

          <fieldset className="grid gap-1.5">
            <legend className="cb-muted text-xs font-semibold">Metode Pembayaran</legend>
            <div className="grid grid-cols-2 gap-1.5 sm:grid-cols-4">
              {paymentMethods.map((method) => {
                const on = paymentMethod === method;
                return (
                  <button
                    key={method}
                    type="button"
                    aria-pressed={on}
                    onClick={() => setPaymentMethod(method)}
                    className={`h-9 rounded-xl px-2 text-xs font-semibold transition ${on ? "bg-[var(--cb-pill)] text-[var(--cb-on-pill)]" : "bg-[var(--cb-glass-2)] shadow-[inset_0_0_0_1px_var(--cb-line-2)] hover:bg-[var(--cb-glass-3)]"}`}
                  >
                    {method}
                  </button>
                );
              })}
            </div>
          </fieldset>

          <div className="grid gap-1.5">
            <div className="flex items-center justify-between">
              <label htmlFor="cb-paid-amount" className="cb-muted text-xs font-semibold">
                Nominal Bayar (Rp)
              </label>
              <button
                type="button"
                onClick={() => setPaidInput(String(totalAmount))}
                className="text-xs font-semibold text-[var(--cb-primary-ink)] hover:underline"
              >
                Uang Pas
              </button>
            </div>
            <input
              id="cb-paid-amount"
              name="paid_amount"
              type="number"
              min={0}
              step={1}
              className="cb-input font-bold"
              value={paidInput}
              onChange={(e) => setPaidInput(e.target.value)}
            />
            <div className="flex flex-wrap gap-1.5">
              {[20000, 50000, 100000, 200000].map((preset) => (
                <button
                  key={preset}
                  type="button"
                  onClick={() => setPaidInput(String(preset))}
                  className="cb-well rounded-full px-2.5 py-1 text-[11px] font-semibold hover:bg-[var(--cb-line-2)]"
                >
                  {money(preset)}
                </button>
              ))}
            </div>
          </div>

          <div className="cb-well grid gap-1.5 rounded-2xl p-3.5 text-[13.5px]">
            <div className="flex justify-between">
              <span className="cb-muted">Total Belanja</span>
              <b className="text-[16px] font-bold">{money(totalAmount)}</b>
            </div>
            <div className="flex justify-between">
              <span className="cb-muted">Dibayar ({paymentMethod})</span>
              <span className="font-semibold">{money(paidAmount)}</span>
            </div>
            <div className="flex justify-between border-t border-dashed border-[var(--cb-line-2)] pt-2">
              <span className="font-semibold">Kembalian</span>
              <b style={{ color: diff < 0 ? "var(--cb-down)" : "var(--cb-up)" }}>
                {diff < 0 ? `Kurang ${money(Math.abs(diff))}` : money(diff)}
              </b>
            </div>
          </div>

          <button
            type="submit"
            disabled={!canSubmit}
            className="cb-btn cb-btn-primary w-full disabled:cursor-not-allowed disabled:opacity-45"
          >
            <CreditCard size={16} aria-hidden="true" />
            {submitting ? "Menyimpan transaksi..." : "Proses Pembayaran & Lihat Struk"}
          </button>
        </form>
      </Land>
    </div>
  );
}

/* =========================================================================
   Dashboard View (Ringkasan Kinerja Gerai)
   ========================================================================= */
function KpiTile({
  i,
  tone,
  label,
  tip,
  value,
  format,
  delta,
  deltaLabel,
  more,
  onMore,
  children,
}: {
  i: number;
  tone: "sky" | "mint" | "lemon" | "coral";
  label: string;
  tip: string;
  value: number;
  format: (n: number) => string;
  delta?: number;
  deltaLabel: string;
  more?: string;
  onMore?: () => void;
  children: ReactNode;
}) {
  return (
    <motion.article
      className={`cb-tile cb-${tone} grid min-w-0 gap-3 px-5 pb-4 pt-[18px] max-sm:gap-2 max-sm:p-3.5`}
      initial={{ opacity: 0, y: 14 }}
      animate={{ opacity: 1, y: 0 }}
      transition={{ duration: 0.6, ease: BACK, delay: 0.2 + i * 0.08 }}
      whileHover={{ y: -3, transition: { duration: 0.45, ease: BACK } }}
    >
      <h2 className="cb-muted flex items-center gap-1.5 text-[12.5px] font-semibold">
        {label} <InfoDot text={tip} />
      </h2>
      <div className="flex items-end justify-between gap-3">
        <div className="grid min-w-0 gap-2">
          <p className="whitespace-nowrap text-[24px] font-semibold leading-[1.1] tracking-[-0.025em] max-sm:text-[20px]">
            <Count value={value} format={format} duration={1.1} delay={0.3} />
          </p>
          <p className="cb-faint flex flex-wrap items-center gap-1.5 text-[12px]">
            {delta !== undefined && <Delta v={delta} />}
            <span className="max-sm:hidden">{deltaLabel}</span>
          </p>
        </div>
        <div className="flex h-11 w-[84px] flex-none items-end justify-end max-sm:hidden" aria-hidden="true">
          {children}
        </div>
      </div>
      {more && onMore && (
        <button
          type="button"
          onClick={onMore}
          className="cb-muted inline-flex w-full items-center gap-1.5 border-t border-dashed border-[var(--cb-line-2)] pt-2.5 text-left text-[12.5px] font-semibold underline decoration-[var(--cb-line-2)] underline-offset-[3px] hover:decoration-current max-sm:text-xs"
        >
          {more}
        </button>
      )}
    </motion.article>
  );
}

function MiniBars({ values, delay }: { values: number[]; delay: number }) {
  const max = Math.max(1, ...values);
  return (
    <span className="flex h-[42px] items-stretch gap-[5px]">
      {values.map((v, i) => (
        <span key={i} className="cb-well relative w-[13px] overflow-hidden rounded-[5px]">
          <motion.span
            className="absolute inset-0 rounded-[5px]"
            style={{ background: i === values.length - 1 ? "var(--cb-primary)" : "var(--cb-c2)" }}
            initial={{ y: "100%" }}
            animate={{ y: `${fillY(v, max)}%` }}
            transition={{ duration: 1, ease: EXPO, delay: delay + i * 0.08 }}
          />
        </span>
      ))}
    </span>
  );
}

function Spark({ pts, delay }: { pts: number[]; delay: number }) {
  const id = useId().replace(/:/g, "");
  const safePts = pts.length > 0 ? pts : [0, 0, 0, 0, 0, 0, 0, 0];
  const lo = Math.min(...safePts);
  const hi = Math.max(...safePts);
  const span = Math.max(1, hi - lo);
  const xy = safePts.map((v, i) => [4 + i * (76 / Math.max(1, safePts.length - 1)), 34 - ((v - lo) / span) * 28] as const);
  const line = xy.map(([x, y], i) => `${i ? "L" : "M"}${x.toFixed(1)} ${y.toFixed(1)}`).join(" ");
  const end = xy[xy.length - 1] ?? [80, 34];
  return (
    <svg viewBox="0 0 84 40" className="h-10 w-[84px] overflow-visible">
      <defs>
        <linearGradient id={`${id}g`} x1="0" x2="0" y1="0" y2="1">
          <stop offset="0" style={{ stopColor: "var(--cb-c1)", stopOpacity: 0.28 }} />
          <stop offset="1" style={{ stopColor: "var(--cb-c1)", stopOpacity: 0 }} />
        </linearGradient>
      </defs>
      <motion.path d={`${line} L80 40 L4 40 Z`} fill={`url(#${id}g)`} initial={{ opacity: 0 }} animate={{ opacity: 1 }} transition={{ duration: 0.8, delay: delay + 0.4 }} />
      <motion.path d={line} fill="none" stroke="var(--cb-c1)" strokeWidth={2.2} strokeLinecap="round" strokeLinejoin="round" initial={{ pathLength: 0 }} animate={{ pathLength: 1 }} transition={{ duration: 1.2, ease: IN_OUT, delay }} />
      <motion.circle cx={end[0]} cy={end[1]} r={3.2} fill="var(--cb-surface)" stroke="var(--cb-c1)" strokeWidth={2.2} initial={{ scale: 0 }} animate={{ scale: 1 }} transition={{ duration: 0.5, ease: BACK, delay: delay + 1.0 }} />
    </svg>
  );
}

function MiniRing({ share, delay }: { share: number; delay: number }) {
  const clamped = Math.max(0, Math.min(1, share));
  return (
    <span className="relative h-[46px] w-[46px]">
      <svg viewBox="0 0 44 44" className="h-full w-full -rotate-90">
        <circle cx="22" cy="22" r="17" fill="none" strokeWidth={5} stroke="var(--cb-well)" />
        <motion.circle cx="22" cy="22" r="17" fill="none" strokeWidth={5} stroke="var(--cb-c3)" strokeLinecap="round" initial={{ pathLength: 0 }} animate={{ pathLength: clamped }} transition={{ duration: 1.2, ease: IN_OUT, delay }} />
      </svg>
      <b className="absolute inset-0 grid place-items-center text-[11px] font-semibold">
        <Count value={clamped * 100} format={(n) => `${Math.round(n)}%`} duration={1.2} delay={delay} />
      </b>
    </span>
  );
}

function Equaliser({ values, delay }: { values: number[]; delay: number }) {
  const max = Math.max(1, ...values);
  return (
    <span className="flex h-[42px] items-stretch gap-[3px]">
      {values.map((v, i) => (
        <span key={i} className="cb-well relative w-[5px] overflow-hidden rounded-[3px]">
          <motion.span
            className="absolute inset-0 rounded-[3px]"
            style={{ background: i === values.length - 1 ? "var(--cb-primary)" : "var(--cb-c2)" }}
            initial={{ y: "100%" }}
            animate={{ y: `${fillY(v, max)}%` }}
            transition={{ duration: 0.9, ease: EXPO, delay: delay + i * 0.04 }}
          />
        </span>
      ))}
    </span>
  );
}

const TICKS = 31;
const GAUGE_ARC = "M30 125 A90 90 0 0 1 210 125";
const TICK_LINES = Array.from({ length: TICKS }, (_, i) => {
  const a = Math.PI - (i / (TICKS - 1)) * Math.PI;
  const r1 = 104,
    r2 = i % 5 === 0 ? 113 : 109;
  return { x1: 120 + r1 * Math.cos(a), y1: 125 - r1 * Math.sin(a), x2: 120 + r2 * Math.cos(a), y2: 125 - r2 * Math.sin(a) };
});

function Gauge({ score, healthyLabel }: { score: number; healthyLabel: string }) {
  const id = useId().replace(/:/g, "");
  const reduce = useReducedMotion();
  const v = useMotionValue(0);
  useEffect(() => {
    if (reduce) {
      v.set(score);
      return;
    }
    const c = animate(v, score, { duration: 1.4, delay: 0.3, ease: IN_OUT });
    return () => c.stop();
  }, [score, reduce, v]);
  const len = useTransform(v, (x) => x / 100);
  const kx = useTransform(v, (x) => 120 + 90 * Math.cos(Math.PI - (x / 100) * Math.PI));
  const ky = useTransform(v, (x) => 125 - 90 * Math.sin(Math.PI - (x / 100) * Math.PI));
  const txt = useTransform(v, (x) => String(Math.round(x)));
  const [lit, setLit] = useState(-1);
  useMotionValueEvent(v, "change", (x) => {
    const n = x > 0.5 ? Math.round((x / 100) * (TICKS - 1)) : -1;
    setLit((p) => (p === n ? p : n));
  });

  return (
    <div className="relative mx-auto mt-0.5 w-full max-w-[290px]">
      <svg viewBox="0 0 240 136" className="block h-auto w-full overflow-visible" role="img" aria-label={`Skor kesiapan stok gerai ${score} dari 100`}>
        <defs>
          <linearGradient id={`${id}g`} x1="0" x2="1" y1="0" y2="0">
            <stop offset="0" style={{ stopColor: "var(--cb-c2)" }} />
            <stop offset=".55" style={{ stopColor: "var(--cb-c1)" }} />
            <stop offset="1" style={{ stopColor: "var(--cb-c4)" }} />
          </linearGradient>
        </defs>
        <g>
          {TICK_LINES.map((t, i) => (
            <line key={i} x1={t.x1} y1={t.y1} x2={t.x2} y2={t.y2} stroke="var(--cb-primary)" strokeWidth={2} strokeLinecap="round" style={{ opacity: i <= lit ? 0.85 : 0.14, transition: "opacity .25s" }} />
          ))}
        </g>
        <path d={GAUGE_ARC} fill="none" stroke="var(--cb-well)" strokeWidth={16} strokeLinecap="round" />
        <motion.path d={GAUGE_ARC} fill="none" stroke={`url(#${id}g)`} strokeWidth={16} strokeLinecap="round" style={{ pathLength: len }} />
        <motion.circle r={10} cx={kx} cy={ky} fill="var(--cb-surface)" stroke="var(--cb-primary)" strokeWidth={3} />
        <motion.circle r={4} cx={kx} cy={ky} fill="var(--cb-primary)" />
      </svg>
      <div className="absolute inset-x-0 bottom-0 grid justify-items-center gap-0.5">
        <p className="flex items-center gap-1.5">
          <motion.b className="text-[34px] font-semibold leading-none tracking-[-0.035em]">{txt}</motion.b>
        </p>
        <small className="cb-faint text-xs">{healthyLabel}</small>
      </div>
    </div>
  );
}

function RevenueChart({
  currentYear,
  currentMonthIndex,
  monthlyRevenue,
  avgOrderValue,
}: {
  currentYear: number;
  currentMonthIndex: number;
  monthlyRevenue: { cur: number[]; prev: number[] };
  avgOrderValue: number;
}) {
  const [year, setYear] = useState<"cur" | "prev">("cur");
  const [pinned, setPinned] = useState(currentMonthIndex);
  const [shown, setShown] = useState(currentMonthIndex);
  const [capKey, setCapKey] = useState(0);
  const [entered, setEntered] = useState(false);
  const [plotRef, plot] = useSize<HTMLDivElement>();
  const colsRef = useRef<HTMLDivElement>(null);
  const btns = useRef<(HTMLButtonElement | null)[]>([]);
  const reduce = useReducedMotion();

  useEffect(() => {
    const t = window.setTimeout(() => setEntered(true), reduce ? 0 : 1200);
    return () => window.clearTimeout(t);
  }, [reduce]);

  const cur = monthlyRevenue.cur;
  const prev = monthlyRevenue.prev;
  const data = year === "cur" ? cur : prev;
  const rawMax = Math.max(100000, ...cur, ...prev) * 1.1;
  const step = Math.ceil(rawMax / 4 / 50000) * 50000;
  const max = Math.max(200000, step * 4);
  const activeMonths = year === "cur" ? Math.max(1, currentMonthIndex + 1) : 12;
  const total = data.slice(0, activeMonths).reduce((a, b) => a + b, 0);
  const avg = total / activeMonths;
  const yr = year === "cur" ? currentYear : currentYear - 1;
  const v = data[shown] ?? 0;
  const yoy = year === "cur" && (prev[shown] ?? 0) > 0 ? ((cur[shown] ?? 0) - (prev[shown] ?? 0)) / (prev[shown] ?? 1) : null;
  const H = plot.h || 238;
  const barTop = (H * fillY(v, max)) / 100;
  const tipY = Math.max(-10, Math.min(H - 122, barTop - 96 - 14));

  const nearest = (x: number) => {
    const box = colsRef.current?.getBoundingClientRect();
    if (!box || !box.width) return shown;
    return Math.max(0, Math.min(11, Math.floor(((x - box.left) / box.width) * 12)));
  };

  const onKey = (i: number) => (e: ReactKeyboardEvent<HTMLButtonElement>) => {
    const n = e.key === "ArrowRight" ? i + 1 : e.key === "ArrowLeft" ? i - 1 : e.key === "Home" ? 0 : e.key === "End" ? 11 : -1;
    if (n < 0 || n > 11) return;
    e.preventDefault();
    setPinned(n);
    setShown(n);
    btns.current[n]?.focus();
  };

  const glide = entered ? { duration: 0.55, ease: EXPO } : { duration: 0.7, ease: EXPO, delay: 1.0 };

  return (
    <>
      <header className="mb-3.5 flex min-h-8 flex-wrap items-center gap-x-2.5 gap-y-1">
        <h2 className="flex items-center gap-1.5 text-[15px] font-semibold">
          Omzet Bulanan <InfoDot text="Total penjualan POS BCR Petcare per bulan berdasarkan transaksi tercatat." />
        </h2>
        <span className="cb-faint text-[12.5px] max-sm:order-3 max-sm:w-full">
          {money(total)} {year === "cur" ? "tahun berjalan" : `di ${currentYear - 1}`}
        </span>
        <div className="ml-auto">
          <Segmented
            small
            label="Tahun"
            items={[
              { id: "prev", label: String(currentYear - 1) },
              { id: "cur", label: String(currentYear) },
            ]}
            value={year}
            onChange={(y) => setYear(y as "cur" | "prev")}
          />
        </div>
      </header>

      <div className="relative pb-7">
        <div ref={plotRef} className="relative h-[238px] max-sm:h-[210px]">
          <div className="absolute inset-0 flex flex-col justify-between" aria-hidden="true">
            {Array.from({ length: 5 }, (_, i) => (
              <div key={i} className="relative h-0 pl-14 max-sm:pl-12">
                <motion.i className="block origin-left border-t border-dashed border-[var(--cb-line-2)]" initial={{ scaleX: 0 }} animate={{ scaleX: 1 }} transition={{ duration: 1.1, ease: EXPO, delay: 0.4 + i * 0.06 }} />
                <span className="cb-faint absolute left-0 -top-2 w-12 text-right text-[11px] max-sm:w-10">
                  <Count value={max * (1 - i / 4)} format={(n) => (n < 500 ? "Rp 0" : moneyShort(n))} duration={0.8} />
                </span>
              </div>
            ))}
          </div>

          <motion.div
            className="pointer-events-none absolute left-14 right-0 top-0 z-[2] h-0 border-t-[1.5px] border-dashed border-[var(--cb-c4)] max-sm:left-12"
            initial={{ opacity: 0, y: H }}
            animate={{ opacity: 1, y: H * (1 - Math.min(1, avg / max)) }}
            transition={{ duration: 1, ease: EXPO, delay: entered ? 0.15 : 0.9 }}
            aria-hidden="true"
          >
            <span className="absolute -top-[21px] right-0 rounded-md bg-[var(--cb-sea-soft)] px-[7px] py-px text-[11px] font-semibold text-[var(--cb-sea)]">
              rata-rata {moneyShort(avg)}
            </span>
          </motion.div>

          <div
            ref={colsRef}
            role="group"
            aria-label={`Omzet bulanan, ${yr}.`}
            className="absolute inset-y-0 left-14 right-0 grid grid-cols-12 max-sm:left-12"
            onPointerMove={(e) => {
              if (e.pointerType === "mouse") {
                const i = nearest(e.clientX);
                if (i !== shown) setShown(i);
              }
            }}
            onPointerLeave={(e) => {
              if (e.pointerType === "mouse") setShown(pinned);
            }}
            onClick={(e) => {
              const i = nearest(e.clientX);
              setPinned(i);
              setShown(i);
              setCapKey((k) => k + 1);
            }}
          >
            <motion.div
              className="pointer-events-none absolute inset-y-0 left-0 z-[1] flex justify-center"
              style={{ width: "calc(100% / 12)" }}
              initial={{ x: "0%", opacity: 0 }}
              animate={{ x: `${shown * 100}%`, opacity: 1 }}
              transition={{ x: glide, opacity: { duration: 0.3, delay: entered ? 0 : 1.0 } }}
              aria-hidden="true"
            >
              <span className="relative h-full w-[min(30px,66%)] overflow-hidden rounded-full">
                <motion.span
                  className="cb-lens absolute inset-0 rounded-full"
                  initial={{ y: "100%" }}
                  animate={{ y: `${fillY(v, max)}%` }}
                  transition={entered ? { duration: 0.6, ease: EXPO } : { duration: 0.8, ease: EXPO, delay: 1.0 }}
                >
                  <motion.span
                    key={capKey}
                    className="absolute left-1/2 top-[7px] -ml-[5px] h-2.5 w-2.5 rounded-full bg-white shadow-[0_0_0_4px_rgba(255,255,255,.3)]"
                    initial={{ scale: capKey ? 1.8 : 1 }}
                    animate={{ scale: 1 }}
                    transition={{ duration: 0.6, ease: BACK }}
                  />
                </motion.span>
              </span>
            </motion.div>

            {MONTHS.map((m, i) => (
              <button
                key={m}
                ref={(el) => {
                  btns.current[i] = el;
                }}
                type="button"
                tabIndex={i === pinned ? 0 : -1}
                aria-label={`${m} ${yr}: ${money(data[i] ?? 0)}`}
                onFocus={() => setShown(i)}
                onBlur={() => setShown(pinned)}
                onKeyDown={onKey(i)}
                className="group relative flex h-full justify-center rounded-[10px] focus-visible:outline-offset-[-2px]"
              >
                <span className="relative h-full w-[min(30px,66%)] overflow-hidden rounded-full">
                  <motion.span
                    className="cb-hatch absolute inset-0 rounded-full"
                    initial={{ y: "100%" }}
                    animate={{ y: `${fillY(data[i] ?? 0, max)}%` }}
                    transition={{ duration: entered ? 0.7 : 1.0, ease: EXPO, delay: (entered ? 0.05 : 0.4) + i * 0.03 }}
                  />
                </span>
                <motion.span className={`absolute -bottom-[25px] text-[11px] transition-colors ${i === shown ? "font-semibold" : "cb-faint"}`} initial={{ opacity: 0, y: 6 }} animate={{ opacity: 1, y: 0 }} transition={{ duration: 0.5, delay: 0.4 + i * 0.03 }}>
                  {m}
                </motion.span>
              </button>
            ))}

            <motion.div
              className="pointer-events-none absolute left-0 top-0 z-[3]"
              style={{ width: "calc(100% / 12)" }}
              initial={{ x: "0%", y: tipY, opacity: 0, scale: 0.9 }}
              animate={{ x: `${shown * 100}%`, y: tipY, opacity: 1, scale: 1 }}
              transition={{ x: glide, y: glide, opacity: { duration: 0.4, delay: entered ? 0 : 1.2 }, scale: { duration: 0.5, ease: BACK, delay: entered ? 0 : 1.2 } }}
              aria-hidden="true"
            >
              <motion.div className="cb-tip absolute left-1/2 top-0 min-w-[172px] rounded-xl px-3 py-2.5 text-xs" initial={false} animate={{ x: `-${10 + (shown / 11) * 80}%` }} transition={glide}>
                <p className="mb-[7px] flex items-center justify-between gap-2 font-semibold">
                  <span>
                    {MONTHS[shown]} {yr}
                  </span>
                </p>
                <dl className="m-0 grid gap-1">
                  <div className="flex justify-between gap-4">
                    <dt className="opacity-70">Omzet</dt>
                    <dd className="m-0 font-semibold">{money(v)}</dd>
                  </div>
                  <div className="flex justify-between gap-4">
                    <dt className="opacity-70">Est. Struk</dt>
                    <dd className="m-0 font-semibold">{avgOrderValue > 0 ? num(Math.round(v / avgOrderValue)) : "0"}</dd>
                  </div>
                  <div className="flex justify-between gap-4">
                    <dt className="opacity-70">vs tahun lalu</dt>
                    <dd className={`m-0 font-semibold ${yoy === null ? "" : yoy >= 0 ? "is-up" : "is-down"}`}>
                      {yoy === null ? "—" : `${yoy >= 0 ? "+" : "−"}${Math.abs(yoy * 100).toFixed(1)}%`}
                    </dd>
                  </div>
                </dl>
              </motion.div>
            </motion.div>
          </div>
        </div>
      </div>
    </>
  );
}

function Heatmap({ matrix }: { matrix: number[][] }) {
  const max = Math.max(1, ...matrix.flat());
  const level = (v: number) => (v <= 0 ? 0 : Math.max(1, Math.ceil((v / max) * 4)));
  const [hot, setHot] = useState<{ r: number; c: number; x: number; y: number } | null>(null);
  const cardRef = useRef<HTMLDivElement>(null);

  const show = (r: number, c: number, el: HTMLElement) => {
    const card = cardRef.current?.getBoundingClientRect();
    const rc = el.getBoundingClientRect();
    if (!card) return;
    setHot({ r, c, x: rc.left - card.left + rc.width / 2, y: rc.top - card.top });
  };

  return (
    <div ref={cardRef} className="relative">
      <header className="mb-3.5 flex min-h-8 items-center gap-2.5">
        <h2 className="flex items-center gap-1.5 text-[15px] font-semibold">
          Jam Sibuk Kasir <InfoDot text="Kepadatan transaksi gerai per hari & jam dalam 4 minggu terakhir." />
        </h2>
        <div className="cb-faint ml-auto flex items-center gap-1 text-[11px]" aria-hidden="true">
          <span className="mx-[3px]">0</span>
          {[0, 1, 2, 3, 4].map((l) => (
            <i key={l} className="h-3.5 w-3.5 rounded" style={{ background: `var(--cb-heat-${l})` }} />
          ))}
          <span className="mx-[3px]">{Math.max(...matrix.flat())}</span>
        </div>
      </header>
      <div className="grid grid-cols-[98px_repeat(7,minmax(0,1fr))] items-center gap-[7px] max-md:grid-cols-[50px_repeat(7,minmax(0,1fr))] max-md:gap-[5px]" onPointerLeave={() => setHot(null)}>
        <span />
        {DAYS.map((d) => (
          <span key={d} className="cb-faint text-center text-[11px]">
            {d}
          </span>
        ))}
        {matrix.map((row, r) => (
          <div key={r} className="contents">
            <span className="cb-faint whitespace-nowrap text-[11px]">
              <span className="max-md:hidden">{DAYPARTS[r]}</span>
              <span className="md:hidden">{DAYPART_SHORT[r]}</span>
            </span>
            {row.map((v, c) => (
              <span key={c} className="h-8 max-md:h-[26px]" onPointerEnter={(e) => show(r, c, e.currentTarget)}>
                <motion.i
                  className="block h-full rounded-[10px] max-md:rounded-[7px]"
                  style={{
                    background: `var(--cb-heat-${level(v)})`,
                    boxShadow: hot && hot.r === r && hot.c === c ? "0 0 0 2px var(--cb-surface), 0 0 0 3.5px var(--cb-primary)" : undefined,
                    transition: "background-color .35s, box-shadow .2s",
                  }}
                  initial={{ scale: 0.4, opacity: 0 }}
                  animate={{ scale: 1, opacity: 1 }}
                  transition={{ duration: 0.6, ease: BACK, delay: 0.25 + (r * 7 + c) * 0.02 }}
                />
              </span>
            ))}
          </div>
        ))}
      </div>
      <AnimatePresence>
        {hot && (
          <motion.div
            className="cb-tip pointer-events-none absolute left-0 top-0 z-[3] grid gap-px whitespace-nowrap rounded-[10px] px-[11px] py-[7px] text-xs"
            initial={{ opacity: 0, scale: 0.94, x: hot.x, y: hot.y - 52 }}
            animate={{ opacity: 1, scale: 1, x: hot.x, y: hot.y - 52 }}
            exit={{ opacity: 0, scale: 0.94 }}
            transition={{ duration: 0.2 }}
            style={{ translateX: "-50%" }}
            aria-hidden="true"
          >
            <b className="font-semibold">{num(matrix[hot.r]?.[hot.c] ?? 0)} transaksi</b>
            <span className="opacity-70">
              {DAYS[hot.c]}, {DAYPARTS[hot.r]}
            </span>
          </motion.div>
        )}
      </AnimatePresence>
    </div>
  );
}

const GAP = 1.4;
function Donut({ parts }: { parts: { label: string; value: number }[] }) {
  const total = parts.reduce((s, p) => s + p.value, 0);
  const [focus, setFocus] = useState(-1);
  let acc = 0;
  const segs = parts.map((p) => {
    const len = total > 0 ? (p.value / total) * 100 : 0;
    const s = { start: acc, len };
    acc += len;
    return s;
  });
  const big = parts.reduce((b, p, j) => (p.value > (parts[b]?.value ?? 0) ? j : b), 0);
  const k = focus < 0 ? big : focus;
  const activePart = parts[k];

  return (
    <>
      <header className="mb-3.5 flex min-h-8 items-center">
        <h2 className="flex items-center gap-1.5 text-[15px] font-semibold">
          Metode Pembayaran <InfoDot text="Distribusi transaksi bulan ini menurut kanal pembayaran." />
        </h2>
      </header>
      <div className="grid grid-cols-[minmax(0,1fr)_168px] items-center gap-[18px] max-sm:grid-cols-1">
        <div className="min-w-0">
          <p className="text-[26px] font-semibold leading-[1.1] tracking-[-0.025em]">
            <Count value={total} format={num} duration={1.1} delay={0.3} />
          </p>
          <p className="cb-faint mt-1.5 text-[12.5px]">transaksi bulan ini</p>
          <ul className="m-0 mt-3.5 grid list-none gap-0.5 p-0">
            {parts.map((part, i) => (
              <li key={part.label}>
                <button
                  type="button"
                  aria-pressed={focus === i}
                  onPointerEnter={() => setFocus(i)}
                  onPointerLeave={() => setFocus(-1)}
                  onClick={() => setFocus((f) => (f === i ? -1 : i))}
                  className={`-ml-2 flex w-full items-center gap-[9px] rounded-[9px] px-2 py-1.5 transition-[background-color,opacity] duration-200 hover:bg-[var(--cb-well)] ${focus >= 0 && focus !== i ? "opacity-40" : ""}`}
                >
                  <i className="h-2.5 w-2.5 flex-none rounded-[3px]" style={{ background: `var(--cb-c${(i % 5) + 1})` }} />
                  <span className="cb-muted flex-1 text-left text-[12.5px]">{part.label}</span>
                  <b className="text-[12.5px] font-semibold">{num(part.value)}</b>
                </button>
              </li>
            ))}
          </ul>
        </div>
        <div className="relative aspect-square w-[168px] max-sm:row-start-1 max-sm:w-40 max-sm:justify-self-center">
          <svg viewBox="0 0 160 160" className="block h-full w-full overflow-visible" role="img" aria-label="Metode pembayaran">
            <circle cx="80" cy="80" r="62" fill="none" stroke="var(--cb-well)" strokeWidth={20} />
            {total > 0 &&
              segs.map((s, i) =>
                s.len > 0 ? (
                  <motion.circle
                    key={i}
                    cx="80"
                    cy="80"
                    r="62"
                    fill="none"
                    strokeWidth={20}
                    stroke={`var(--cb-c${(i % 5) + 1})`}
                    className="cursor-pointer"
                    onPointerEnter={() => setFocus(i)}
                    onPointerLeave={() => setFocus(-1)}
                    initial={{ pathLength: 0, rotate: -90 }}
                    animate={{
                      pathLength: Math.max(0.005, s.len - GAP) / 100,
                      rotate: -90 + (s.start + GAP / 2) * 3.6,
                      opacity: focus < 0 || focus === i ? 1 : 0.32,
                      scale: focus === i ? 1.06 : 1,
                    }}
                    transition={{ duration: 0.9, ease: IN_OUT, delay: 0.25 + i * 0.1 }}
                    style={{ originX: "50%", originY: "50%" }}
                  />
                ) : null,
              )}
          </svg>
          <div className="pointer-events-none absolute inset-0 grid place-content-center text-center">
            <b className="text-[24px] font-semibold leading-[1.1] tracking-[-0.03em]">
              {total > 0 && activePart ? `${Math.round((activePart.value / total) * 100)}%` : "0%"}
            </b>
            <small className="cb-faint text-xs">{total > 0 ? activePart?.label : "Belum ada"}</small>
          </div>
        </div>
      </div>
    </>
  );
}

function DashboardView({
  analytics,
  posEnabled,
  canManageProducts,
  canManageUsers,
  dokterPanelUrl,
  onGo,
  onOpenNewProduct,
  onOpenNewUser,
  onRefresh,
  refreshing,
}: {
  analytics: WorkspaceAnalytics;
  posEnabled: boolean;
  canManageProducts: boolean;
  canManageUsers: boolean;
  dokterPanelUrl?: string | null;
  onGo: (v: View) => void;
  onOpenNewProduct: () => void;
  onOpenNewUser: () => void;
  onRefresh: () => void;
  refreshing: boolean;
}) {
  const healthyStock = Math.max(0, analytics.totalProductsCount - analytics.lowStockCount);
  const stockScore = analytics.totalProductsCount > 0 ? Math.round((healthyStock / analytics.totalProductsCount) * 100) : 100;
  const todayDelta = calcDelta(analytics.todaySales, analytics.yesterdaySales);
  const monthDelta = calcDelta(analytics.monthSales, analytics.prevMonthSales);
  const itemsDelta = calcDelta(analytics.monthItemsSold, analytics.prevMonthItemsSold);

  return (
    <div className="flex flex-col gap-4">
      <motion.div className="flex flex-wrap items-center justify-between gap-2.5" initial={{ opacity: 0, y: 8 }} animate={{ opacity: 1, y: 0 }} transition={{ duration: 0.5 }}>
        <p className="cb-faint flex items-center gap-1.5 text-[12.5px]">
          <Clock size={15} aria-hidden="true" />
          {posEnabled ? (
            <>Operasional Gerai · Shift Saya: <b className="text-[var(--cb-text)]">{analytics.shiftCount} struk ({money(analytics.shiftSales)})</b></>
          ) : (
            <>Manajemen BCR Petcare &amp; Shop · Modul POS dinonaktifkan sesuai konfigurasi TA</>
          )}
        </p>
        <div className="flex flex-wrap gap-2">
          <button type="button" className="cb-btn" onClick={onRefresh} disabled={refreshing}>
            <RefreshCw size={15} className={refreshing ? "animate-spin" : ""} aria-hidden="true" />
            Segarkan
          </button>
          {canManageProducts && (
            <button type="button" className="cb-btn" onClick={onOpenNewProduct}>
              <Plus size={15} aria-hidden="true" />
              Tambah Produk
            </button>
          )}
          {posEnabled ? (
            <button type="button" className="cb-btn cb-btn-primary" onClick={() => onGo("pos")}>
              <ShoppingCart size={16} aria-hidden="true" />
              Buka Kasir POS
            </button>
          ) : (
            canManageUsers && (
              <button type="button" className="cb-btn cb-btn-primary" onClick={onOpenNewUser}>
                <UserPlus size={16} aria-hidden="true" />
                Tambah Pengguna
              </button>
            )
          )}
        </div>
      </motion.div>

      <div className="grid grid-cols-12 gap-4 max-sm:gap-3">
        {posEnabled ? (
          <section aria-label="Ringkasan penjualan" className="col-span-12 grid grid-cols-2 gap-4 max-sm:gap-2.5 md:grid-cols-4">
            <KpiTile
              i={0}
              tone="sky"
              label="Omzet Hari Ini"
              tip="Total transaksi POS hari ini di klinik & pet shop."
              value={analytics.todaySales}
              format={money}
              delta={todayDelta}
              deltaLabel="vs kemarin"
              more="Lihat transaksi"
              onMore={() => onGo("orders")}
            >
              <MiniBars values={analytics.dailyTrend.slice(-3)} delay={0.35} />
            </KpiTile>

            <KpiTile
              i={1}
              tone="mint"
              label="Omzet Bulan Ini"
              tip="Akumulasi penjualan bulan berjalan."
              value={analytics.monthSales}
              format={money}
              delta={monthDelta}
              deltaLabel="vs bulan lalu"
              more="Buka kasir POS"
              onMore={() => onGo("pos")}
            >
              <Spark pts={analytics.dailyTrend} delay={0.35} />
            </KpiTile>

            <KpiTile
              i={2}
              tone="lemon"
              label="Item Terjual (Bulan)"
              tip="Jumlah unit produk terjual bulan ini."
              value={analytics.monthItemsSold}
              format={num}
              delta={itemsDelta}
              deltaLabel="vs bulan lalu"
              more="Kelola produk"
              onMore={() => onGo("products")}
            >
              <MiniRing share={analytics.totalProductsCount > 0 ? healthyStock / analytics.totalProductsCount : 1} delay={0.35} />
            </KpiTile>

            <KpiTile
              i={3}
              tone="coral"
              label="Rata-rata Struk"
              tip="Rata-rata nilai belanja per transaksi bulan ini."
              value={analytics.avgOrderValue}
              format={money}
              deltaLabel={`${analytics.todayTransactionsCount} struk hari ini`}
              more="Riwayat nota"
              onMore={() => onGo("orders")}
            >
              <Equaliser values={analytics.dailyTrend} delay={0.35} />
            </KpiTile>
          </section>
        ) : (
          <section aria-label="Ringkasan klinik dan akun" className="col-span-12 grid grid-cols-2 gap-4 max-sm:gap-2.5 md:grid-cols-4">
            <KpiTile
              i={0}
              tone="sky"
              label="Pengguna Aktif"
              tip="Total akun customer, dokter, dan admin yang aktif."
              value={analytics.activeUsersCount ?? 0}
              format={num}
              deltaLabel={`dari ${analytics.totalUsersCount ?? 0} akun terdaftar`}
              more={canManageUsers ? "Kelola pengguna" : undefined}
              onMore={canManageUsers ? () => onGo("users") : undefined}
            >
              <MiniRing share={(analytics.totalUsersCount ?? 0) > 0 ? (analytics.activeUsersCount ?? 0) / (analytics.totalUsersCount ?? 1) : 1} delay={0.35} />
            </KpiTile>

            <KpiTile
              i={1}
              tone="mint"
              label="Dokter Hewan"
              tip="Akun dokter hewan yang terdaftar untuk jadwal & konsultasi."
              value={analytics.doctorsCount ?? 0}
              format={num}
              deltaLabel="Atur jadwal via Panel Dokter"
              more={dokterPanelUrl ? "Panel Dokter" : undefined}
              onMore={dokterPanelUrl ? () => { window.location.href = dokterPanelUrl; } : undefined}
            >
              <MiniBars values={[1, Math.max(1, analytics.doctorsCount ?? 1), Math.max(1, analytics.doctorsCount ?? 1)]} delay={0.35} />
            </KpiTile>

            <KpiTile
              i={2}
              tone="lemon"
              label="Customer Terdaftar"
              tip="Pemilik hewan peliharaan yang terdaftar."
              value={analytics.customersCount ?? 0}
              format={num}
              deltaLabel="Email & Google OAuth"
              more={canManageUsers ? "Lihat daftar" : undefined}
              onMore={canManageUsers ? () => onGo("users") : undefined}
            >
              <Spark pts={[1, 2, 2, 3, Math.max(1, analytics.customersCount ?? 1)]} delay={0.35} />
            </KpiTile>

            <KpiTile
              i={3}
              tone="coral"
              label="Total Produk Gerai"
              tip="Jumlah produk aksesori & makanan yang tercatat di inventaris."
              value={analytics.totalProductsCount}
              format={num}
              deltaLabel={`${analytics.lowStockCount} stok menipis/habis`}
              more="Kelola produk"
              onMore={() => onGo("products")}
            >
              <MiniRing share={analytics.totalProductsCount > 0 ? healthyStock / analytics.totalProductsCount : 1} delay={0.35} />
            </KpiTile>
          </section>
        )}

        <Land i={1} className="cb-ocean col-span-12 flex flex-col p-5 max-sm:p-4 md:grid md:grid-cols-2 md:items-center md:gap-x-6 xl:col-span-4 xl:flex" label="Kesiapan stok gerai">
          <header className="mb-3.5 flex min-h-8 items-center md:col-span-2">
            <h2 className="flex items-center gap-1.5 text-[15px] font-semibold">
              Kesiapan Stok Gerai <InfoDot text="Persentase produk dengan stok aman di atas batas menipis." />
            </h2>
          </header>
          <Gauge score={stockScore} healthyLabel={`${healthyStock}/${analytics.totalProductsCount} produk aman`} />
          <div className="flex flex-col xl:contents">
            <div className="mt-4 grid gap-1">
              <h3 className="text-sm font-semibold">
                {analytics.lowStockCount === 0 ? "Semua stok produk aman" : `${analytics.lowStockCount} produk perlu perhatian`}
              </h3>
              <p className="cb-muted text-[12.5px]">
                {analytics.outOfStockCount > 0
                  ? `${analytics.outOfStockCount} produk stoknya habis dan perlu segera diisi ulang.`
                  : "Stok siap melayani transaksi pelanggan di kasir."}
              </p>
            </div>
            <button type="button" onClick={() => onGo("products")} className="mt-auto inline-flex items-center gap-1.5 self-start pt-3.5 text-[12.5px] font-semibold underline decoration-[var(--cb-line-2)] underline-offset-[3px] hover:decoration-current">
              {canManageProducts ? "Kelola stok produk" : "Periksa katalog stok"} <ArrowRight size={14} aria-hidden="true" />
            </button>
          </div>
        </Land>

        {posEnabled && (
          <>
            <Land i={2} className="cb-pane col-span-12 p-5 max-sm:p-4 xl:col-span-8" label="Omzet bulanan">
              <RevenueChart
                currentYear={analytics.currentYear}
                currentMonthIndex={analytics.currentMonthIndex}
                monthlyRevenue={analytics.monthlyRevenue}
                avgOrderValue={analytics.avgOrderValue}
              />
            </Land>

            <Land i={3} className="cb-pane col-span-12 p-5 max-sm:p-4 xl:col-span-7" label="Jam sibuk kasir">
              <Heatmap matrix={analytics.heatmap} />
            </Land>

            <Land i={4} className="cb-pane col-span-12 p-5 max-sm:p-4 xl:col-span-5" label="Metode pembayaran">
              <Donut parts={analytics.paymentBreakdown} />
            </Land>
          </>
        )}

        {!posEnabled && (
          <Land i={2} className="cb-pane col-span-12 flex flex-col justify-between gap-4 p-5 max-sm:p-4 xl:col-span-8" label="Akses cepat manajemen">
            <header>
              <h2 className="text-[16px] font-semibold">Navigasi Cepat Manajemen Klinik &amp; Toko</h2>
              <p className="cb-faint mt-1 text-xs">
                Kelola akun pengguna, jadwal praktik dokter, dan katalog stok produk dari satu panel.
              </p>
            </header>
            <div className="grid gap-3 sm:grid-cols-3">
              {canManageUsers && (
                <button type="button" onClick={() => onGo("users")} className="cb-well flex flex-col items-start gap-1.5 rounded-2xl p-4 text-left transition hover:bg-[var(--cb-glass-3)]">
                  <Users size={18} className="text-[var(--cb-primary)]" aria-hidden="true" />
                  <b className="text-sm font-semibold">Kelola Pengguna</b>
                  <span className="cb-faint text-xs">Tambah akun dokter/admin, ubah peran, atau nonaktifkan akun.</span>
                </button>
              )}
              <button type="button" onClick={() => onGo("products")} className="cb-well flex flex-col items-start gap-1.5 rounded-2xl p-4 text-left transition hover:bg-[var(--cb-glass-3)]">
                <Package size={18} className="text-[var(--cb-primary)]" aria-hidden="true" />
                <b className="text-sm font-semibold">Katalog &amp; Stok</b>
                <span className="cb-faint text-xs">Pantau stok aksesori &amp; makanan hewan peliharaan.</span>
              </button>
              {dokterPanelUrl && (
                <a href={dokterPanelUrl} className="cb-well flex flex-col items-start gap-1.5 rounded-2xl p-4 text-left transition hover:bg-[var(--cb-glass-3)]">
                  <Stethoscope size={18} className="text-[var(--cb-primary)]" aria-hidden="true" />
                  <b className="text-sm font-semibold">Jadwal Praktik</b>
                  <span className="cb-faint text-xs">Buka panel jadwal dokter tanpa akses pencatatan medis.</span>
                </a>
              )}
            </div>
          </Land>
        )}
      </div>
    </div>
  );
}

/* =========================================================================
   Orders / Riwayat Transaksi View + OrderSheet
   ========================================================================= */
function OrdersView({
  orders,
  paymentMethods,
  analytics,
  onOpen,
  onGoPos,
}: {
  orders: WorkspaceOrder[];
  paymentMethods: string[];
  analytics: WorkspaceAnalytics;
  onOpen: (id: number) => void;
  onGoPos: () => void;
}) {
  const [period, setPeriod] = useState<"all" | "today">("all");
  const [method, setMethod] = useState<string>("all");
  const [q, setQ] = useState("");

  const shown = useMemo(() => {
    const query = q.trim().toLowerCase().replace(/^#/, "");
    return orders.filter((o) => {
      if (period === "today" && !o.isToday) return false;
      if (method !== "all" && o.payment !== method) return false;
      if (query && !`${o.invoiceCode} ${o.customer} ${o.cashier} ${o.payment}`.toLowerCase().includes(query)) return false;
      return true;
    });
  }, [orders, period, method, q]);

  const stats = [
    { label: "Transaksi hari ini", value: analytics.todayTransactionsCount, f: num, meta: `${money(analytics.todaySales)} omzet hari ini` },
    { label: "Shift saya", value: analytics.shiftCount, f: num, meta: `${money(analytics.shiftSales)} diproses hari ini` },
    { label: "Item terjual (bulan)", value: analytics.monthItemsSold, f: num, meta: `${analytics.monthTransactionsCount} transaksi bulan ini` },
    { label: "Rata-rata transaksi", value: analytics.avgOrderValue, f: money, meta: "Pembelian langsung di toko" },
  ];

  return (
    <div className="flex flex-col gap-4">
      <section aria-label="Ringkasan transaksi" className="grid grid-cols-2 gap-4 max-sm:gap-2.5 xl:grid-cols-4">
        {stats.map((s, i) => (
          <motion.div
            key={s.label}
            className={`${i === 0 ? "cb-tile cb-sky" : "cb-pane"} grid min-w-0 content-start gap-1.5 rounded-[22px] px-5 py-[18px] max-sm:p-4`}
            initial={{ opacity: 0, y: 20, scale: 0.985 }}
            animate={{ opacity: 1, y: 0, scale: 1 }}
            transition={{ duration: 0.7, ease: EXPO, delay: 0.08 + i * 0.06 }}
          >
            <p className="cb-muted text-[12.5px] font-semibold">{s.label}</p>
            <p className="text-[24px] font-semibold leading-[1.1] tracking-[-0.025em] max-sm:text-[20px]">
              <Count value={s.value} format={s.f} duration={1.0} delay={0.2} />
            </p>
            <p className="cb-faint truncate text-[12px]">{s.meta}</p>
          </motion.div>
        ))}
      </section>

      <div className="flex flex-wrap items-center gap-2.5">
        <Segmented
          tabs
          label="Periode transaksi"
          items={[
            { id: "all", label: "Semua" },
            { id: "today", label: "Hari Ini" },
          ]}
          counts={{ all: orders.length, today: orders.filter((o) => o.isToday).length }}
          value={period}
          onChange={setPeriod}
        />

        <div className="flex flex-wrap gap-1.5" role="group" aria-label="Metode pembayaran">
          {["all", ...paymentMethods].map((m) => (
            <button
              key={m}
              type="button"
              aria-pressed={method === m}
              onClick={() => setMethod(m)}
              className={`h-8 rounded-full px-[13px] text-[12.5px] font-semibold transition-colors ${method === m ? "bg-[var(--cb-pill)] text-[var(--cb-on-pill)]" : "cb-muted bg-[var(--cb-glass-2)] shadow-[inset_0_0_0_1px_var(--cb-line)] hover:text-[var(--cb-text)]"}`}
            >
              {m === "all" ? "Semua metode" : m}
            </button>
          ))}
        </div>

        <label className="relative ml-auto min-w-0 flex-[1_1_220px] sm:max-w-[300px]">
          <span className="sr-only">Cari transaksi</span>
          <Search size={16} className="cb-faint pointer-events-none absolute left-[13px] top-1/2 -translate-y-1/2" aria-hidden="true" />
          <input id="orders-search" name="orders_search" type="search" className="cb-input cb-input-pill cb-input-search" placeholder="Cari invoice, pembeli, kasir..." value={q} onChange={(e) => setQ(e.target.value)} />
        </label>

        <button type="button" className="cb-btn cb-btn-primary" onClick={onGoPos}>
          <Plus size={15} aria-hidden="true" />
          Transaksi Baru
        </button>
      </div>

      <Land i={2} className="cb-pane overflow-hidden" label="Riwayat transaksi">
        <div className="cb-scroll overflow-x-auto">
          <table className="w-full border-collapse text-[13.5px]">
            <thead>
              <tr className="cb-muted bg-[var(--cb-surface-2)] text-left text-xs">
                <th scope="col" className="whitespace-nowrap border-b border-[var(--cb-line)] py-2.5 pl-5 pr-3.5 font-semibold max-sm:pl-4">Invoice</th>
                <th scope="col" className="whitespace-nowrap border-b border-[var(--cb-line)] px-3.5 py-2.5 font-semibold">Pembeli</th>
                <th scope="col" className="whitespace-nowrap border-b border-[var(--cb-line)] px-3.5 py-2.5 font-semibold max-md:hidden">Waktu</th>
                <th scope="col" className="whitespace-nowrap border-b border-[var(--cb-line)] px-3.5 py-2.5 font-semibold max-lg:hidden">Metode</th>
                <th scope="col" className="whitespace-nowrap border-b border-[var(--cb-line)] px-3.5 py-2.5 text-right font-semibold max-md:hidden">Item</th>
                <th scope="col" className="whitespace-nowrap border-b border-[var(--cb-line)] px-3.5 py-2.5 text-right font-semibold">Total</th>
                <th scope="col" className="whitespace-nowrap border-b border-[var(--cb-line)] py-2.5 pl-3.5 pr-5 font-semibold max-sm:hidden">Kasir</th>
              </tr>
            </thead>
            <tbody>
              {shown.map((o, i) => (
                <motion.tr
                  key={o.id}
                  tabIndex={0}
                  onClick={() => onOpen(o.id)}
                  onKeyDown={(e) => {
                    if (e.key === "Enter" || e.key === " ") {
                      e.preventDefault();
                      onOpen(o.id);
                    }
                  }}
                  className="cb-row cursor-pointer border-b border-[var(--cb-line)] last:border-b-0 focus-visible:outline-offset-[-2px]"
                  initial={{ opacity: 0, y: 8 }}
                  animate={{ opacity: 1, y: 0 }}
                  transition={{ duration: 0.4, ease: CALM, delay: Math.min(i, 10) * 0.03 }}
                >
                  <td className="h-[52px] whitespace-nowrap py-1.5 pl-5 pr-3.5 font-semibold tracking-[.01em] max-sm:pl-4">{o.invoiceCode}</td>
                  <td className="whitespace-nowrap px-3.5 py-1.5">
                    <span className="flex items-center gap-2.5 leading-[1.3]">
                      <Avatar initials={initialsOf(o.customer)} hue={o.hue} size={28} />
                      <span className="min-w-0">
                        <b className="block font-semibold">{o.customer}</b>
                        <small className="cb-faint block text-xs sm:hidden">{o.payment}</small>
                      </span>
                    </span>
                  </td>
                  <td className="cb-muted whitespace-nowrap px-3.5 py-1.5 max-md:hidden">
                    <span className="block">{relTime(o.placedMinutes)}</span>
                    <small className="cb-faint text-[11px]">{o.createdAtLabel}</small>
                  </td>
                  <td className="whitespace-nowrap px-3.5 py-1.5 max-lg:hidden">
                    <span className="cb-well rounded-full px-2.5 py-1 text-xs font-semibold">{o.payment}</span>
                  </td>
                  <td className="whitespace-nowrap px-3.5 py-1.5 text-right max-md:hidden">
                    {o.lines.reduce((s, l) => s + l.qty, 0)}
                  </td>
                  <td className="whitespace-nowrap px-3.5 py-1.5 text-right font-semibold">{money(o.totalAmount)}</td>
                  <td className="cb-muted whitespace-nowrap py-1.5 pl-3.5 pr-5 max-sm:hidden">{o.cashier}</td>
                </motion.tr>
              ))}
            </tbody>
          </table>
          {shown.length === 0 && (
            <div className="cb-muted grid place-items-center gap-1.5 px-4 py-14 text-center">
              <b className="font-semibold text-[var(--cb-text)]">Belum ada transaksi</b>
              <span>Coba ubah filter atau buat transaksi baru di Kasir POS.</span>
            </div>
          )}
        </div>
      </Land>
    </div>
  );
}

/* =========================================================================
   Products / Manajemen Produk View (Full CRUD untuk Admin + POS Picker)
   ========================================================================= */
function ProductsView({
  products,
  stockMovements,
  categories,
  canManageProducts,
  posEnabled,
  onAddProduct,
  onEditProduct,
  onAdjustStock,
  onDeleteProduct,
  onPickForPos,
}: {
  products: WorkspaceProduct[];
  stockMovements: WorkspaceStockMovement[];
  categories: string[];
  canManageProducts: boolean;
  posEnabled: boolean;
  onAddProduct: () => void;
  onEditProduct: (p: WorkspaceProduct) => void;
  onAdjustStock: (p: WorkspaceProduct) => void;
  onDeleteProduct: (p: WorkspaceProduct) => void;
  onPickForPos: (productId: number) => void;
}) {
  const [q, setQ] = useState("");
  const [cat, setCat] = useState("");
  const [lowOnly, setLowOnly] = useState(false);

  const shown = useMemo(() => {
    const query = q.trim().toLowerCase();
    return products.filter((p) => {
      if (cat && p.category !== cat) return false;
      if (lowOnly && p.stock > LOW_STOCK_LIMIT) return false;
      if (query && !`${p.name} ${p.category} ${p.description ?? ""}`.toLowerCase().includes(query)) return false;
      return true;
    });
  }, [products, q, cat, lowOnly]);

  const lowCount = products.filter((p) => p.stock > 0 && p.stock <= LOW_STOCK_LIMIT).length;
  const outCount = products.filter((p) => p.stock <= 0).length;

  return (
    <div className="flex flex-col gap-4">
      <div className="grid grid-cols-2 gap-4 max-sm:gap-2.5 sm:grid-cols-4">
        <div className="cb-tile cb-sky rounded-[22px] px-5 py-4">
          <p className="cb-muted text-xs font-semibold">Total Produk</p>
          <p className="mt-1 text-2xl font-bold">{num(products.length)}</p>
        </div>
        <div className="cb-pane rounded-[22px] px-5 py-4">
          <p className="cb-muted text-xs font-semibold">Stok Aman</p>
          <p className="mt-1 text-2xl font-bold">{num(products.length - lowCount - outCount)}</p>
        </div>
        <div className="cb-pane rounded-[22px] px-5 py-4">
          <p className="cb-muted text-xs font-semibold">Stok Menipis (≤ {LOW_STOCK_LIMIT})</p>
          <p className="mt-1 text-2xl font-bold" style={{ color: lowCount > 0 ? "var(--cb-warn)" : undefined }}>{num(lowCount)}</p>
        </div>
        <div className="cb-pane rounded-[22px] px-5 py-4">
          <p className="cb-muted text-xs font-semibold">Stok Habis</p>
          <p className="mt-1 text-2xl font-bold" style={{ color: outCount > 0 ? "var(--cb-down)" : undefined }}>{num(outCount)}</p>
        </div>
      </div>

      <div className="flex flex-wrap items-center gap-2.5">
        <label className="relative min-w-0 flex-[1_1_220px] sm:max-w-[280px]">
          <span className="sr-only">Cari produk</span>
          <Search size={16} className="cb-faint pointer-events-none absolute left-3 top-1/2 -translate-y-1/2" aria-hidden="true" />
          <input id="products-search" name="products_search" type="search" className="cb-input cb-input-pill cb-input-search" placeholder="Cari produk..." value={q} onChange={(e) => setQ(e.target.value)} />
        </label>

        <select id="products-category-filter" name="products_category_filter" className="cb-input cb-input-pill cb-input-auto min-w-[170px]" value={cat} onChange={(e) => setCat(e.target.value)} aria-label="Filter kategori">
          <option value="">Semua Kategori</option>
          {categories.map((c) => (
            <option key={c} value={c}>
              {c}
            </option>
          ))}
        </select>

        <button
          type="button"
          aria-pressed={lowOnly}
          onClick={() => setLowOnly((v) => !v)}
          className={`h-10 rounded-full px-4 text-xs font-semibold transition ${lowOnly ? "bg-[var(--cb-pill)] text-[var(--cb-on-pill)]" : "cb-btn"}`}
        >
          Stok Menipis / Habis
        </button>

        {canManageProducts && (
          <button type="button" onClick={onAddProduct} className="cb-btn cb-btn-primary ml-auto">
            <Plus size={16} aria-hidden="true" />
            Tambah Produk
          </button>
        )}
      </div>

      {shown.length === 0 ? (
        <div className="cb-pane cb-muted grid place-items-center gap-2 px-4 py-14 text-center">
          <b className="font-semibold text-[var(--cb-text)]">Tidak ada produk yang cocok</b>
          <span className="text-xs">Ubah kata kunci pencarian atau tambahkan produk baru ke katalog gerai.</span>
        </div>
      ) : (
        <div className="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-3">
          {shown.map((p, idx) => {
            const out = p.stock <= 0;
            const low = !out && p.stock <= LOW_STOCK_LIMIT;
            return (
              <motion.article
                key={p.id}
                initial={{ opacity: 0, y: 12 }}
                animate={{ opacity: 1, y: 0 }}
                transition={{ duration: 0.45, ease: CALM, delay: Math.min(idx, 12) * 0.025 }}
                className="cb-pane flex flex-col justify-between gap-3 p-4"
              >
                <div className="flex items-start gap-3">
                  <span className="cb-thumb h-11 w-11 rounded-2xl text-xs" style={{ ["--h" as string]: String(p.hue) } as CSSProperties}>
                    {initialsOf(p.name)}
                  </span>
                  <div className="min-w-0 flex-1">
                    <span className="cb-faint text-[11px] font-semibold">
                      {p.category}{p.sku ? ` · ${p.sku}` : ""}
                    </span>
                    <h3 className="text-[14.5px] font-semibold leading-snug">{p.name}</h3>
                    {p.isActive === false && (
                      <span className="mt-1 inline-block rounded-full bg-[var(--cb-warn-soft)] px-2 py-0.5 text-[10px] font-bold text-[var(--cb-warn)]">
                        Nonaktif di Katalog Customer
                      </span>
                    )}
                  </div>
                  <span
                    className="rounded-full px-2.5 py-0.5 text-[11px] font-bold"
                    style={{
                      background: out ? "var(--cb-down-soft)" : low ? "var(--cb-warn-soft)" : "var(--cb-up-soft)",
                      color: out ? "var(--cb-down)" : low ? "var(--cb-warn)" : "var(--cb-up)",
                    }}
                  >
                    {out ? "Habis" : `Stok ${p.stock}`}
                  </span>
                </div>
                {p.description && <p className="cb-faint line-clamp-2 text-xs">{p.description}</p>}
                <div className="flex flex-wrap items-center justify-between gap-2 border-t border-[var(--cb-line)] pt-2.5">
                  <b className="text-[15px] font-bold">{money(p.price)}</b>
                  <div className="flex items-center gap-1.5">
                    {canManageProducts && (
                      <>
                        <button
                          type="button"
                          onClick={() => onAdjustStock(p)}
                          aria-label={`Sesuaikan stok ${p.name}`}
                          className="cb-btn cb-btn-sm"
                        >
                          <Plus size={13} aria-hidden="true" />
                          Stok
                        </button>
                        <button
                          type="button"
                          onClick={() => onEditProduct(p)}
                          aria-label={`Edit ${p.name}`}
                          className="cb-btn cb-btn-sm"
                        >
                          <Pencil size={13} aria-hidden="true" />
                          Edit
                        </button>
                        <button
                          type="button"
                          onClick={() => onDeleteProduct(p)}
                          aria-label={`Hapus ${p.name}`}
                          className="cb-btn cb-btn-sm cb-btn-danger"
                        >
                          <Trash2 size={13} aria-hidden="true" />
                        </button>
                      </>
                    )}
                    {posEnabled && (
                      <button
                        type="button"
                        disabled={out}
                        onClick={() => onPickForPos(p.id)}
                        className="cb-btn cb-btn-sm cb-btn-ink disabled:cursor-not-allowed disabled:opacity-45"
                      >
                        + Kasir
                      </button>
                    )}
                  </div>
                </div>
              </motion.article>
            );
          })}
        </div>
      )}

      <section className="cb-pane overflow-hidden" aria-label="Riwayat pergerakan stok">
        <div className="border-b border-[var(--cb-line)] px-5 py-3.5">
          <h2 className="text-[15px] font-bold">Riwayat Pergerakan Stok (Audit)</h2>
          <p className="cb-faint text-xs">Mencatat seluruh stok masuk, koreksi admin, dan pengurangan transaksi kasir.</p>
        </div>
        <div className="overflow-x-auto">
          <table className="w-full border-collapse text-left text-[13px]">
            <thead>
              <tr className="border-b border-[var(--cb-line)] text-[11px] font-bold uppercase tracking-wider text-[var(--cb-muted)]">
                <th className="py-3 pl-5 pr-3">Produk</th>
                <th className="px-3 py-3">Tipe</th>
                <th className="px-3 py-3">Perubahan</th>
                <th className="px-3 py-3 max-md:hidden">Catatan</th>
                <th className="py-3 pl-3 pr-5 text-right max-sm:hidden">Waktu</th>
              </tr>
            </thead>
            <tbody>
              {stockMovements.length === 0 ? (
                <tr>
                  <td colSpan={5} className="cb-faint px-5 py-8 text-center text-xs">Belum ada pergerakan stok tercatat.</td>
                </tr>
              ) : (
                stockMovements.slice(0, 20).map((m) => (
                  <tr key={m.id} className="border-b border-[var(--cb-line)] last:border-b-0">
                    <td className="py-2.5 pl-5 pr-3">
                      <div className="font-semibold">{m.productName}</div>
                      <small className="cb-faint text-[11px]">{m.actorName}</small>
                    </td>
                    <td className="px-3 py-2.5">
                      <span
                        className="rounded-full px-2.5 py-0.5 text-[11px] font-bold"
                        style={{
                          background: m.type === "in" ? "var(--cb-up-soft)" : m.type === "out" ? "var(--cb-down-soft)" : "var(--cb-primary-soft)",
                          color: m.type === "in" ? "var(--cb-up)" : m.type === "out" ? "var(--cb-down)" : "var(--cb-primary-ink)",
                        }}
                      >
                        {m.typeLabel}
                      </span>
                    </td>
                    <td className="px-3 py-2.5 tabular-nums font-semibold">
                      {m.stockBefore} &rarr; {m.stockAfter} ({m.type === "out" ? "-" : "+"}{m.quantity})
                    </td>
                    <td className="px-3 py-2.5 text-xs cb-muted max-md:hidden">{m.notes ?? m.referenceType ?? "-"}</td>
                    <td className="py-2.5 pl-3 pr-5 text-right text-xs cb-faint max-sm:hidden">{m.createdAtLabel}</td>
                  </tr>
                ))
              )}
            </tbody>
          </table>
        </div>
      </section>
    </div>
  );
}

/* =========================================================================
   Slide-over Sheet + OrderSheet + Product CRUD Sheet & Delete Dialog
   ========================================================================= */
function Sheet({ open, onClose, title, children, footer }: { open: boolean; onClose: () => void; title: ReactNode; children: ReactNode; footer?: ReactNode }) {
  const closeRef = useRef<HTMLButtonElement>(null);
  const back = useRef<HTMLElement | null>(null);
  useEffect(() => {
    if (!open) return;
    back.current = document.activeElement instanceof HTMLElement ? document.activeElement : null;
    const t = window.setTimeout(() => closeRef.current?.focus(), 60);
    const onKey = (e: KeyboardEvent) => {
      if (e.key === "Escape") onClose();
    };
    window.addEventListener("keydown", onKey);
    return () => {
      window.clearTimeout(t);
      window.removeEventListener("keydown", onKey);
      back.current?.focus();
    };
  }, [open, onClose]);

  return (
    <AnimatePresence>
      {open && (
        <div className="fixed inset-0 z-[70]">
          <motion.div className="absolute inset-0 bg-[rgba(14,14,32,.32)] backdrop-blur-[6px] [.cb[data-theme=dark]_&]:bg-black/60" initial={{ opacity: 0 }} animate={{ opacity: 1 }} exit={{ opacity: 0 }} transition={{ duration: 0.25 }} onClick={onClose} />
          <motion.div
            role="dialog"
            aria-modal="true"
            aria-label={typeof title === "string" ? title : "Panel Detail"}
            className="cb-float absolute bottom-3 right-3 top-3 flex w-[min(460px,calc(100vw-24px))] flex-col overflow-hidden rounded-[28px] max-sm:inset-0 max-sm:w-full max-sm:rounded-none"
            initial={{ x: "105%" }}
            animate={{ x: 0 }}
            exit={{ x: "105%" }}
            transition={{ duration: 0.5, ease: EXPO }}
          >
            <div className="flex items-center gap-2.5 border-b border-[var(--cb-line)] px-[22px] py-5">
              <h2 className="text-[20px] font-bold tracking-[-0.02em]">{title}</h2>
              <button ref={closeRef} type="button" onClick={onClose} aria-label="Tutup" className="cb-muted ml-auto grid h-9 w-9 place-items-center rounded-full transition-colors hover:bg-[var(--cb-well)] hover:text-[var(--cb-text)]">
                <X size={18} aria-hidden="true" />
              </button>
            </div>
            <div className="cb-scroll grid flex-1 content-start gap-[18px] overflow-y-auto p-[22px]">{children}</div>
            {footer && <div className="flex items-center justify-end gap-2 border-t border-[var(--cb-line)] px-[22px] py-3.5 max-sm:pb-[max(14px,env(safe-area-inset-bottom))]">{footer}</div>}
          </motion.div>
        </div>
      )}
    </AnimatePresence>
  );
}

function OrderSheet({ order, onClose }: { order: WorkspaceOrder | null; onClose: () => void }) {
  const [held, setHeld] = useState<WorkspaceOrder | null>(order);
  useEffect(() => {
    if (order) setHeld(order);
  }, [order]);
  const o = order ?? held;

  return (
    <Sheet
      open={!!order}
      onClose={onClose}
      title={o ? o.invoiceCode : "Transaksi"}
      footer={
        o && (
          <>
            <button type="button" className="cb-btn cb-btn-ghost" onClick={onClose}>
              Tutup
            </button>
            <a href={o.receiptUrl} target="_blank" rel="noopener noreferrer" className="cb-btn cb-btn-primary">
              <Printer size={15} aria-hidden="true" />
              Buka &amp; Cetak Struk
            </a>
          </>
        )
      }
    >
      {o && (
        <>
          <div className="cb-faint flex flex-wrap items-center gap-x-3 gap-y-1 text-[12.5px]">
            <span className="inline-flex items-center gap-1.5 font-semibold" style={{ color: "var(--cb-up)" }}>
              <span className="h-2 w-2 rounded-full" style={{ background: "var(--cb-up)" }} aria-hidden="true" />
              Lunas
            </span>
            <span>{o.createdAtLabel} WIB</span>
            <span className="inline-flex items-center gap-1.5">
              <Store size={14} aria-hidden="true" />
              Di Toko (POS)
            </span>
          </div>

          <ol className="relative m-0 grid list-none grid-cols-3 p-0" aria-label="Status transaksi POS">
            <span className="cb-well absolute left-[16%] right-[16%] top-[13px] h-[3px] rounded-full" aria-hidden="true">
              <motion.span className="block h-full origin-left rounded-full bg-[var(--cb-primary)]" initial={{ scaleX: 0 }} animate={{ scaleX: 1 }} transition={{ duration: 0.7, ease: EXPO, delay: 0.15 }} />
            </span>
            {["Keranjang", "Dibayar", "Selesai"].map((step) => (
              <li key={step} className="relative grid justify-items-center gap-1.5 text-center">
                <span className="grid h-7 w-7 place-items-center rounded-full bg-[var(--cb-pill)] text-[11px] font-bold text-[var(--cb-on-pill)]">
                  <Check size={14} strokeWidth={2.6} aria-hidden="true" />
                </span>
                <span className="text-[11px] font-semibold">{step}</span>
              </li>
            ))}
          </ol>

          <section className="grid gap-3 border-t border-[var(--cb-line)] pt-[18px]" aria-label="Item produk">
            <h3 className="text-[15px] font-semibold">Rincian Item</h3>
            <ul className="m-0 grid list-none gap-3 p-0">
              {o.lines.map((l, idx) => (
                <li key={`${l.name}-${idx}`} className="flex items-center gap-3">
                  <span className="cb-thumb h-10 w-10 rounded-xl text-[13px]" style={{ ["--h" as string]: String(l.hue) } as CSSProperties} aria-hidden="true">
                    {initialsOf(l.name)}
                  </span>
                  <span className="min-w-0 flex-1">
                    <b className="block truncate font-semibold">{l.name}</b>
                    <small className="cb-faint text-xs">
                      {l.qty} × {money(l.price)}
                    </small>
                  </span>
                  <b className="font-semibold">{money(l.subtotal)}</b>
                </li>
              ))}
            </ul>
            <dl className="m-0 grid gap-1.5 text-[13.5px]">
              <div className="cb-muted flex justify-between">
                <dt>Total Belanja</dt>
                <dd className="m-0 font-semibold text-[var(--cb-text)]">{money(o.totalAmount)}</dd>
              </div>
              <div className="cb-muted flex justify-between">
                <dt>Bayar ({o.payment})</dt>
                <dd className="m-0">{money(o.paidAmount)}</dd>
              </div>
              <div className="flex justify-between border-t border-dashed border-[var(--cb-line-2)] pt-2 text-[15px] font-semibold">
                <dt>Kembalian</dt>
                <dd className="m-0" style={{ color: "var(--cb-up)" }}>
                  {money(o.changeAmount)}
                </dd>
              </div>
            </dl>
          </section>

          <section className="grid grid-cols-2 gap-3" aria-label="Info transaksi">
            <div className="cb-well rounded-[14px] p-3.5">
              <h3 className="cb-faint mb-1 text-xs font-semibold">Pembeli &amp; Catatan</h3>
              <p className="text-[13px]">
                <b>{o.customer}</b>
                <br />
                <span className="cb-muted">{o.notes || "Tidak ada catatan"}</span>
              </p>
            </div>
            <div className="cb-well rounded-[14px] p-3.5">
              <h3 className="cb-faint mb-1 text-xs font-semibold">Kasir Penanggung Jawab</h3>
              <p className="text-[13px]">
                <b>{o.cashier}</b>
                <br />
                <span className="cb-muted">{o.payment}</span>
              </p>
            </div>
          </section>
        </>
      )}
    </Sheet>
  );
}

function ProductFormSheet({
  open,
  mode,
  product,
  categories,
  storeUrl,
  baseUrl,
  onClose,
  onSaved,
  toast,
}: {
  open: boolean;
  mode: "create" | "edit";
  product: WorkspaceProduct | null;
  categories: string[];
  storeUrl: string | null;
  baseUrl: string | null;
  onClose: () => void;
  onSaved: (dashboard: AdminBootstrapData, message: string) => void;
  toast: (t: string) => void;
}) {
  const [sku, setSku] = useState("");
  const [name, setName] = useState("");
  const [category, setCategory] = useState(categories[0] ?? "");
  const [price, setPrice] = useState("");
  const [stock, setStock] = useState("10");
  const [description, setDescription] = useState("");
  const [isActive, setIsActive] = useState(true);
  const [saving, setSaving] = useState(false);
  const [errorMsg, setErrorMsg] = useState<string | null>(null);

  useEffect(() => {
    if (!open) return;
    setErrorMsg(null);
    if (mode === "edit" && product) {
      setSku(product.sku ?? "");
      setName(product.name);
      setCategory(product.category);
      setPrice(String(product.price));
      setStock(String(product.stock));
      setDescription(product.description ?? "");
      setIsActive(product.isActive !== false);
    } else {
      setSku("");
      setName("");
      setCategory(categories[0] ?? "");
      setPrice("");
      setStock("10");
      setDescription("");
      setIsActive(true);
    }
  }, [open, mode, product, categories]);

  const handleSubmit = async (e: FormEvent) => {
    e.preventDefault();
    setErrorMsg(null);

    const url = mode === "edit" && product && baseUrl ? `${baseUrl}/${product.id}` : storeUrl;
    if (!url) return;

    setSaving(true);
    try {
      const res = await fetch(url, {
        method: mode === "edit" ? "PATCH" : "POST",
        headers: {
          "Content-Type": "application/json",
          Accept: "application/json",
          "X-CSRF-TOKEN": getCsrfToken(),
        },
        body: JSON.stringify({
          sku: sku.trim() || null,
          name: name.trim(),
          category,
          price: Math.max(0, parseInt(price || "0", 10) || 0),
          stock: Math.max(0, parseInt(stock || "0", 10) || 0),
          description: description.trim() || null,
          is_active: isActive,
        }),
      });
      const body = await res.json();
      if (!res.ok) {
        const firstErr =
          body?.errors && typeof body.errors === "object"
            ? Object.values(body.errors).flat()[0]
            : null;
        throw new Error(String(firstErr || body?.message || "Gagal menyimpan produk."));
      }

      onSaved(body.dashboard as AdminBootstrapData, String(body.message || "Produk berhasil disimpan."));
      onClose();
    } catch (err) {
      const msg = err instanceof Error ? err.message : "Gagal menyimpan produk.";
      setErrorMsg(msg);
      toast(msg);
    } finally {
      setSaving(false);
    }
  };

  return (
    <Sheet
      open={open}
      onClose={onClose}
      title={mode === "edit" ? "Edit Data Produk" : "Tambah Produk Baru"}
      footer={
        <>
          <button type="button" className="cb-btn cb-btn-ghost" onClick={onClose} disabled={saving}>
            Batal
          </button>
          <button type="submit" form="admin-product-form" className="cb-btn cb-btn-primary disabled:opacity-45" disabled={saving}>
            {saving ? "Menyimpan..." : mode === "edit" ? "Simpan Perubahan" : "Simpan Produk"}
          </button>
        </>
      }
    >
      <form id="admin-product-form" onSubmit={handleSubmit} className="grid gap-4">
        {errorMsg && (
          <div role="alert" className="rounded-2xl px-3.5 py-2.5 text-xs font-semibold" style={{ background: "var(--cb-down-soft)", color: "var(--cb-down)" }}>
            {errorMsg}
          </div>
        )}

        <label className="grid gap-1.5">
          <span className="cb-muted text-xs font-semibold">SKU Produk (Opsional)</span>
          <input
            id="product-form-sku"
            name="sku"
            className="cb-input font-mono text-xs"
            placeholder="Otomatis jika dikosongkan"
            value={sku}
            onChange={(e) => setSku(e.target.value)}
            maxLength={50}
          />
        </label>

        <label className="grid gap-1.5">
          <span className="cb-muted text-xs font-semibold">Nama Produk</span>
          <input
            id="product-form-name"
            name="name"
            className="cb-input"
            placeholder="Contoh: Royal Canin Hair & Skin 2kg"
            value={name}
            onChange={(e) => setName(e.target.value)}
            maxLength={255}
            required
          />
        </label>

        <label className="grid gap-1.5">
          <span className="cb-muted text-xs font-semibold">Kategori</span>
          <select id="product-form-category" name="category" className="cb-input" value={category} onChange={(e) => setCategory(e.target.value)} required>
            {categories.map((c) => (
              <option key={c} value={c}>
                {c}
              </option>
            ))}
            {category && !categories.includes(category) && (
              <option value={category}>{category}</option>
            )}
          </select>
        </label>

        <div className="grid grid-cols-2 gap-3">
          <label className="grid gap-1.5">
            <span className="cb-muted text-xs font-semibold">Harga Jual (Rp)</span>
            <input
              id="product-form-price"
              name="price"
              type="number"
              min={0}
              step={1}
              className="cb-input font-semibold"
              placeholder="85000"
              value={price}
              onChange={(e) => setPrice(e.target.value)}
              required
            />
          </label>

          <label className="grid gap-1.5">
            <span className="cb-muted text-xs font-semibold">Stok Tersedia</span>
            <input
              id="product-form-stock"
              name="stock"
              type="number"
              min={0}
              step={1}
              className="cb-input font-semibold"
              value={stock}
              onChange={(e) => setStock(e.target.value)}
              required
            />
          </label>
        </div>

        <label className="flex items-center gap-2.5 text-xs font-semibold">
          <input type="checkbox" checked={isActive} onChange={(e) => setIsActive(e.target.checked)} className="rounded" />
          Tampilkan pada katalog Customer (aktif)
        </label>

        <label className="grid gap-1.5">
          <span className="cb-muted text-xs font-semibold">Deskripsi Singkat (Opsional)</span>
          <textarea
            id="product-form-description"
            name="description"
            rows={4}
            className="cb-textarea"
            placeholder="Manfaat, ukuran kemasan, atau dosis anjuran untuk rekomendasi tim kasir & dokter..."
            value={description}
            onChange={(e) => setDescription(e.target.value)}
            maxLength={2000}
          />
        </label>
      </form>
    </Sheet>
  );
}

function StockAdjustSheet({
  product,
  baseUrl,
  onClose,
  onSaved,
  toast,
}: {
  product: WorkspaceProduct | null;
  baseUrl: string | null;
  onClose: () => void;
  onSaved: (dashboard: AdminBootstrapData, message: string) => void;
  toast: (t: string) => void;
}) {
  const [type, setType] = useState<"in" | "out" | "adjustment">("in");
  const [quantity, setQuantity] = useState("5");
  const [notes, setNotes] = useState("");
  const [saving, setSaving] = useState(false);
  const [err, setErr] = useState<string | null>(null);

  useEffect(() => {
    if (!product) return;
    setType("in");
    setQuantity("5");
    setNotes("");
    setErr(null);
  }, [product]);

  const submit = async (e: FormEvent) => {
    e.preventDefault();
    if (!product || !baseUrl) return;
    setErr(null);
    setSaving(true);
    try {
      const res = await fetch(`${baseUrl}/${product.id}/stock`, {
        method: "POST",
        headers: {
          "Content-Type": "application/json",
          Accept: "application/json",
          "X-CSRF-TOKEN": getCsrfToken(),
        },
        body: JSON.stringify({
          type,
          quantity: Math.max(0, parseInt(quantity || "0", 10) || 0),
          notes: notes.trim() || null,
        }),
      });
      const body = await res.json();
      if (!res.ok) {
        const firstErr = body?.errors && typeof body.errors === "object" ? Object.values(body.errors).flat()[0] : null;
        throw new Error(String(firstErr || body?.message || "Gagal menyesuaikan stok."));
      }
      onSaved(body.dashboard as AdminBootstrapData, String(body.message || "Stok berhasil diperbarui."));
      onClose();
    } catch (e2) {
      const msg = e2 instanceof Error ? e2.message : "Gagal menyesuaikan stok.";
      setErr(msg);
      toast(msg);
    } finally {
      setSaving(false);
    }
  };

  return (
    <Sheet
      open={!!product}
      onClose={onClose}
      title={product ? `Penyesuaian Stok · ${product.name}` : "Penyesuaian Stok"}
      footer={
        product && (
          <>
            <button type="button" className="cb-btn cb-btn-ghost" onClick={onClose} disabled={saving}>Batal</button>
            <button type="submit" form="stock-adjust-form" className="cb-btn cb-btn-primary" disabled={saving}>
              {saving ? "Menyimpan..." : "Simpan Mutasi Stok"}
            </button>
          </>
        )
      }
    >
      {product && (
        <form id="stock-adjust-form" onSubmit={submit} className="grid gap-3.5">
          {err && <div role="alert" className="rounded-2xl px-3.5 py-2.5 text-xs font-semibold" style={{ background: "var(--cb-down-soft)", color: "var(--cb-down)" }}>{err}</div>}
          <div className="cb-well rounded-2xl px-3.5 py-2.5 text-xs">
            <span className="cb-faint block">Stok saat ini</span>
            <strong className="text-base tabular-nums">{product.stock} unit</strong>
          </div>
          <label className="grid gap-1">
            <span className="cb-muted text-xs font-semibold">Jenis Mutasi</span>
            <select className="cb-input" value={type} onChange={(e) => setType(e.target.value as "in" | "out" | "adjustment")}>
              <option value="in">Stok Masuk (+ tambah unit)</option>
              <option value="out">Stok Keluar (- kurangi unit)</option>
              <option value="adjustment">Opname / Set Stok Akhir</option>
            </select>
          </label>
          <label className="grid gap-1">
            <span className="cb-muted text-xs font-semibold">{type === "adjustment" ? "Jumlah Stok Akhir" : "Jumlah Unit"}</span>
            <input type="number" min={type === "adjustment" ? 0 : 1} className="cb-input" value={quantity} onChange={(e) => setQuantity(e.target.value)} required />
          </label>
          <label className="grid gap-1">
            <span className="cb-muted text-xs font-semibold">Catatan Mutasi</span>
            <input type="text" maxLength={255} placeholder="Contoh: Restok dari distributor / koreksi opname" className="cb-input" value={notes} onChange={(e) => setNotes(e.target.value)} />
          </label>
        </form>
      )}
    </Sheet>
  );
}

function DeleteProductSheet({
  product,
  baseUrl,
  onClose,
  onDeleted,
  toast,
}: {
  product: WorkspaceProduct | null;
  baseUrl: string | null;
  onClose: () => void;
  onDeleted: (dashboard: AdminBootstrapData, message: string) => void;
  toast: (t: string) => void;
}) {
  const [deleting, setDeleting] = useState(false);

  const confirmDelete = async () => {
    if (!product || !baseUrl) return;
    setDeleting(true);
    try {
      const res = await fetch(`${baseUrl}/${product.id}`, {
        method: "DELETE",
        headers: {
          Accept: "application/json",
          "X-CSRF-TOKEN": getCsrfToken(),
        },
      });
      const body = await res.json();
      if (!res.ok) {
        throw new Error(String(body?.message || "Gagal menghapus produk."));
      }
      onDeleted(body.dashboard as AdminBootstrapData, String(body.message || "Produk berhasil dihapus."));
      onClose();
    } catch (err) {
      toast(err instanceof Error ? err.message : "Gagal menghapus produk.");
    } finally {
      setDeleting(false);
    }
  };

  return (
    <Sheet
      open={!!product}
      onClose={onClose}
      title="Hapus Produk?"
      footer={
        product && (
          <>
            <button type="button" className="cb-btn cb-btn-ghost" onClick={onClose} disabled={deleting}>
              Batal
            </button>
            <button type="button" className="cb-btn cb-btn-danger disabled:opacity-45" onClick={confirmDelete} disabled={deleting}>
              <Trash2 size={15} aria-hidden="true" />
              {deleting ? "Menghapus..." : "Ya, Hapus Produk"}
            </button>
          </>
        )
      }
    >
      {product && (
        <div className="grid gap-4">
          <div className="flex items-center gap-3 rounded-2xl bg-[var(--cb-glass-2)] p-3.5 shadow-[inset_0_0_0_1px_var(--cb-line)]">
            <span className="cb-thumb h-11 w-11 rounded-2xl text-xs" style={{ ["--h" as string]: String(product.hue) } as CSSProperties}>
              {initialsOf(product.name)}
            </span>
            <div className="min-w-0 flex-1">
              <span className="cb-faint text-[11px] font-semibold">{product.category}</span>
              <p className="truncate font-semibold">{product.name}</p>
              <p className="cb-muted text-xs">{money(product.price)} · Stok {product.stock}</p>
            </div>
          </div>
          <p className="cb-muted text-[13.5px] leading-relaxed">
            Produk ini akan dihapus dari katalog kasir dan daftar gerai BCR Petcare. Riwayat transaksi penjualan lama yang sudah tercatat tetap aman.
          </p>
        </div>
      )}
    </Sheet>
  );
}

/* =========================================================================
   Practice Schedules View & Sheet (Admin · 1 Ruang Klinik)
   ========================================================================= */
function AdminSchedulesView({
  schedules,
  doctors,
  clinicRoomName,
  baseUrl,
  onAddSlot,
  onEditSlot,
  onUpdated,
  toast,
}: {
  schedules: WorkspacePracticeSchedule[];
  doctors: WorkspaceDoctorOption[];
  clinicRoomName: string;
  baseUrl: string | null;
  onAddSlot: () => void;
  onEditSlot: (s: WorkspacePracticeSchedule) => void;
  onUpdated: (dashboard: AdminBootstrapData, msg: string) => void;
  toast: (t: string) => void;
}) {
  const [doctorFilter, setDoctorFilter] = useState<number>(0);
  const [dayFilter, setDayFilter] = useState<number>(0);
  const [busyId, setBusyId] = useState<number | null>(null);

  const shown = useMemo(() => {
    return schedules.filter((s) => {
      if (doctorFilter !== 0 && s.doctorId !== doctorFilter) return false;
      if (dayFilter !== 0 && s.dayOfWeek !== dayFilter) return false;
      return true;
    });
  }, [schedules, doctorFilter, dayFilter]);

  const toggleSlot = async (slot: WorkspacePracticeSchedule) => {
    if (!baseUrl) return;
    setBusyId(slot.id);
    try {
      const res = await fetch(`${baseUrl}/${slot.id}?workspace=admin`, {
        method: "PATCH",
        headers: { "Content-Type": "application/json", Accept: "application/json", "X-CSRF-TOKEN": getCsrfToken() },
        body: JSON.stringify({ is_active: !slot.isActive, workspace: "admin" }),
      });
      const body = await res.json();
      if (!res.ok) {
        const firstErr = body?.errors && typeof body.errors === "object" ? Object.values(body.errors).flat()[0] : null;
        throw new Error(String(firstErr || body?.message || "Gagal memperbarui status slot."));
      }
      onUpdated(body.dashboard as AdminBootstrapData, String(body.message || "Status slot diperbarui."));
    } catch (e) {
      toast(e instanceof Error ? e.message : "Gagal memperbarui status slot.");
    } finally {
      setBusyId(null);
    }
  };

  const deleteSlot = async (slot: WorkspacePracticeSchedule) => {
    if (!baseUrl) return;
    setBusyId(slot.id);
    try {
      const res = await fetch(`${baseUrl}/${slot.id}?workspace=admin`, {
        method: "DELETE",
        headers: { Accept: "application/json", "X-CSRF-TOKEN": getCsrfToken() },
      });
      const body = await res.json();
      if (!res.ok) throw new Error(String(body?.message || "Gagal menghapus slot."));
      onUpdated(body.dashboard as AdminBootstrapData, String(body.message || "Slot jadwal dihapus."));
    } catch (e) {
      toast(e instanceof Error ? e.message : "Gagal menghapus slot.");
    } finally {
      setBusyId(null);
    }
  };

  return (
    <div className="grid gap-4 pb-2">
      <div className="cb-pane flex flex-wrap items-center justify-between gap-3 p-4 sm:px-5">
        <div className="space-y-1">
          <div className="flex flex-wrap items-center gap-2">
            <span className="rounded-full bg-[var(--cb-primary-soft)] px-3 py-1 text-xs font-bold text-[var(--cb-primary-ink)]">
              1 Ruang Pemeriksaan · {clinicRoomName}
            </span>
          </div>
          <p className="cb-faint text-xs">
            Jadwal dokter berbagi 1 ruangan klinik secara bergantian. Slot aktif tidak dapat bertabrakan di hari &amp; jam yang sama.
          </p>
        </div>
        <button type="button" onClick={onAddSlot} className="cb-btn cb-btn-primary">
          <Plus size={16} aria-hidden="true" />
          Tambah Slot Jadwal
        </button>
      </div>

      <div className="cb-pane overflow-hidden">
        <div className="flex flex-wrap items-center justify-between gap-2.5 border-b border-[var(--cb-line)] p-4 sm:px-5">
          <div className="flex flex-wrap gap-1.5">
            {[
              { d: 0, label: "Semua Hari" },
              { d: 1, label: "Sen" },
              { d: 2, label: "Sel" },
              { d: 3, label: "Rab" },
              { d: 4, label: "Kam" },
              { d: 5, label: "Jum" },
              { d: 6, label: "Sab" },
              { d: 7, label: "Min" },
            ].map((item) => (
              <button
                key={item.d}
                type="button"
                onClick={() => setDayFilter(item.d)}
                className={`rounded-full px-3 py-1 text-xs font-semibold transition ${
                  dayFilter === item.d ? "bg-[var(--cb-pill)] text-[var(--cb-on-pill)]" : "cb-well hover:bg-[var(--cb-glass-3)]"
                }`}
              >
                {item.label}
              </button>
            ))}
          </div>

          <select
            aria-label="Filter dokter praktik"
            value={doctorFilter}
            onChange={(e) => setDoctorFilter(Number(e.target.value))}
            className="cb-input w-full sm:w-64"
          >
            <option value={0}>Semua Dokter ({doctors.length})</option>
            {doctors.map((d) => (
              <option key={d.id} value={d.id}>{d.name}</option>
            ))}
          </select>
        </div>

        <div className="overflow-x-auto">
          <table className="w-full border-collapse text-left text-[13.5px]">
            <thead>
              <tr className="border-b border-[var(--cb-line)] text-[11px] font-bold uppercase tracking-[0.06em] text-[var(--cb-muted)]">
                <th className="py-3.5 pl-5 pr-3">Dokter Hewan</th>
                <th className="px-3.5 py-3.5">Hari &amp; Jam</th>
                <th className="px-3.5 py-3.5 max-md:hidden">Ruang &amp; Kuota</th>
                <th className="px-3.5 py-3.5">Status</th>
                <th className="py-3.5 pl-3.5 pr-5 text-right">Aksi</th>
              </tr>
            </thead>
            <tbody>
              {shown.length === 0 ? (
                <tr>
                  <td colSpan={5} className="cb-faint px-5 py-10 text-center text-sm">
                    Belum ada slot jadwal pada filter ini.
                  </td>
                </tr>
              ) : (
                shown.map((slot) => (
                  <tr key={slot.id} className="border-b border-[var(--cb-line)] last:border-b-0">
                    <td className="py-3 pl-5 pr-3 font-semibold">
                      <div>{slot.doctorName}</div>
                      {slot.notes && <small className="cb-faint block text-[11px] font-normal">{slot.notes}</small>}
                    </td>
                    <td className="px-3.5 py-3">
                      <div className="font-semibold">{slot.dayLabel}</div>
                      <small className="cb-faint tabular-nums">{slot.timeRangeLabel}</small>
                    </td>
                    <td className="px-3.5 py-3 text-xs max-md:hidden">
                      <div className="font-medium">{slot.roomName}</div>
                      <small className="cb-faint tabular-nums">Kuota {slot.quota} pasien</small>
                    </td>
                    <td className="px-3.5 py-3">
                      <span
                        className="rounded-full px-2.5 py-0.5 text-[11px] font-bold"
                        style={{
                          background: slot.isActive ? "var(--cb-up-soft)" : "var(--cb-warn-soft)",
                          color: slot.isActive ? "var(--cb-up)" : "var(--cb-warn)",
                        }}
                      >
                        {slot.isActive ? "Aktif" : "Nonaktif"}
                      </span>
                    </td>
                    <td className="py-3 pl-3.5 pr-5 text-right">
                      <div className="inline-flex items-center gap-1.5">
                        <button type="button" disabled={busyId === slot.id} onClick={() => toggleSlot(slot)} className="cb-btn cb-btn-sm">
                          {slot.isActive ? "Nonaktifkan" : "Aktifkan"}
                        </button>
                        <button type="button" disabled={busyId === slot.id} onClick={() => onEditSlot(slot)} className="cb-btn cb-btn-sm">
                          <Pencil size={13} aria-hidden="true" />
                          Ubah
                        </button>
                        <button
                          type="button"
                          disabled={busyId === slot.id}
                          onClick={() => deleteSlot(slot)}
                          aria-label={`Hapus slot ${slot.dayLabel} ${slot.timeRangeLabel}`}
                          className="cb-btn cb-btn-sm cb-btn-danger"
                        >
                          <Trash2 size={13} aria-hidden="true" />
                        </button>
                      </div>
                    </td>
                  </tr>
                ))
              )}
            </tbody>
          </table>
        </div>
      </div>
    </div>
  );
}

function AdminScheduleFormSheet({
  open,
  slot,
  doctors,
  clinicRoomName,
  storeUrl,
  baseUrl,
  onClose,
  onSaved,
  toast,
}: {
  open: boolean;
  slot: WorkspacePracticeSchedule | null;
  doctors: WorkspaceDoctorOption[];
  clinicRoomName: string;
  storeUrl: string | null;
  baseUrl: string | null;
  onClose: () => void;
  onSaved: (dashboard: AdminBootstrapData, msg: string) => void;
  toast: (t: string) => void;
}) {
  const [doctorId, setDoctorId] = useState<number>(doctors[0]?.id ?? 0);
  const [dayOfWeek, setDayOfWeek] = useState<number>(1);
  const [startTime, setStartTime] = useState("08:00");
  const [endTime, setEndTime] = useState("13:00");
  const [quota, setQuota] = useState(8);
  const [isActive, setIsActive] = useState(true);
  const [notes, setNotes] = useState("");
  const [saving, setSaving] = useState(false);
  const [err, setErr] = useState<string | null>(null);

  useEffect(() => {
    if (!open) return;
    setErr(null);
    if (slot) {
      setDoctorId(slot.doctorId);
      setDayOfWeek(slot.dayOfWeek);
      setStartTime(slot.startTime);
      setEndTime(slot.endTime);
      setQuota(slot.quota);
      setIsActive(slot.isActive);
      setNotes(slot.notes ?? "");
    } else {
      setDoctorId(doctors[0]?.id ?? 0);
      setDayOfWeek(1);
      setStartTime("08:00");
      setEndTime("13:00");
      setQuota(8);
      setIsActive(true);
      setNotes("");
    }
  }, [open, slot, doctors]);

  const submit = async (e: FormEvent) => {
    e.preventDefault();
    const url = slot ? (baseUrl ? `${baseUrl}/${slot.id}` : null) : storeUrl;
    if (!url) return;
    setErr(null);
    setSaving(true);
    try {
      const res = await fetch(url, {
        method: slot ? "PATCH" : "POST",
        headers: { "Content-Type": "application/json", Accept: "application/json", "X-CSRF-TOKEN": getCsrfToken() },
        body: JSON.stringify({
          workspace: "admin",
          doctor_id: doctorId,
          day_of_week: dayOfWeek,
          start_time: startTime,
          end_time: endTime,
          quota,
          is_active: isActive,
          notes: notes.trim() || null,
        }),
      });
      const body = await res.json();
      if (!res.ok) {
        const firstErr = body?.errors && typeof body.errors === "object" ? Object.values(body.errors).flat()[0] : null;
        throw new Error(String(firstErr || body?.message || "Gagal menyimpan slot jadwal."));
      }
      onSaved(body.dashboard as AdminBootstrapData, String(body.message || "Slot jadwal berhasil disimpan."));
      onClose();
    } catch (e2) {
      const msg = e2 instanceof Error ? e2.message : "Gagal menyimpan slot jadwal.";
      setErr(msg);
      toast(msg);
    } finally {
      setSaving(false);
    }
  };

  return (
    <Sheet
      open={open}
      onClose={onClose}
      title={slot ? `Ubah Slot · ${slot.doctorName}` : "Tambah Slot Jadwal Praktik"}
      footer={
        <>
          <button type="button" className="cb-btn cb-btn-ghost" onClick={onClose} disabled={saving}>Batal</button>
          <button type="submit" form="admin-schedule-slot-form" className="cb-btn cb-btn-primary" disabled={saving || !doctorId}>
            {saving ? "Menyimpan..." : "Simpan Slot"}
          </button>
        </>
      }
    >
      <form id="admin-schedule-slot-form" onSubmit={submit} className="grid gap-3.5">
        {err && (
          <div role="alert" className="rounded-2xl px-3.5 py-2.5 text-xs font-semibold" style={{ background: "var(--cb-down-soft)", color: "var(--cb-down)" }}>
            {err}
          </div>
        )}

        <div className="cb-well rounded-2xl px-3.5 py-2.5 text-xs">
          <span className="cb-faint block">Ruang Klinik</span>
          <strong className="text-[var(--cb-primary-ink)]">{clinicRoomName} (1 Ruang Klinik)</strong>
        </div>

        <label className="grid gap-1">
          <span className="cb-muted text-xs font-semibold">Dokter Hewan</span>
          <select className="cb-input" value={doctorId} onChange={(e) => setDoctorId(Number(e.target.value))} required>
            {doctors.map((d) => <option key={d.id} value={d.id}>{d.name}</option>)}
          </select>
        </label>

        <div className="grid grid-cols-2 gap-3">
          <label className="grid gap-1">
            <span className="cb-muted text-xs font-semibold">Hari</span>
            <select className="cb-input" value={dayOfWeek} onChange={(e) => setDayOfWeek(Number(e.target.value))}>
              <option value={1}>Senin</option>
              <option value={2}>Selasa</option>
              <option value={3}>Rabu</option>
              <option value={4}>Kamis</option>
              <option value={5}>Jumat</option>
              <option value={6}>Sabtu</option>
              <option value={7}>Minggu</option>
            </select>
          </label>
          <label className="grid gap-1">
            <span className="cb-muted text-xs font-semibold">Kuota Pasien</span>
            <input type="number" min={1} max={50} className="cb-input" value={quota} onChange={(e) => setQuota(Number(e.target.value))} required />
          </label>
        </div>

        <div className="grid grid-cols-2 gap-3">
          <label className="grid gap-1">
            <span className="cb-muted text-xs font-semibold">Jam Mulai</span>
            <input type="time" className="cb-input" value={startTime} onChange={(e) => setStartTime(e.target.value)} required />
          </label>
          <label className="grid gap-1">
            <span className="cb-muted text-xs font-semibold">Jam Selesai</span>
            <input type="time" className="cb-input" value={endTime} onChange={(e) => setEndTime(e.target.value)} required />
          </label>
        </div>

        <label className="flex items-center gap-2.5 text-xs font-semibold">
          <input type="checkbox" checked={isActive} onChange={(e) => setIsActive(e.target.checked)} className="rounded" />
          Slot aktif &amp; divalidasi bebas bentrok
        </label>

        <label className="grid gap-1">
          <span className="cb-muted text-xs font-semibold">Catatan Sesi (Opsional)</span>
          <input type="text" maxLength={160} placeholder="Misal: Shift Pagi Umum" className="cb-input" value={notes} onChange={(e) => setNotes(e.target.value)} />
        </label>
      </form>
    </Sheet>
  );
}

/* =========================================================================
   Reservations & QR Check-in Scanner View (Admin · KF-16, KF-18)
   ========================================================================= */
function AdminReservationsView({
  reservations,
  baseUrl,
  scanQrUrl,
  onUpdated,
  toast,
}: {
  reservations: WorkspaceReservation[];
  baseUrl: string | null;
  scanQrUrl: string | null;
  onUpdated: (dashboard: AdminBootstrapData, msg: string) => void;
  toast: (t: string) => void;
}) {
  const [q, setQ] = useState("");
  const [statusFilter, setStatusFilter] = useState("all");
  const [qrInput, setQrInput] = useState("");
  const [scanning, setScanning] = useState(false);
  const [cameraOpen, setCameraOpen] = useState(false);
  const [cameraErr, setCameraErr] = useState<string | null>(null);
  const [scanResult, setScanResult] = useState<{ ok: boolean; msg: string } | null>(null);
  const [busyId, setBusyId] = useState<number | null>(null);
  const videoRef = useRef<HTMLVideoElement>(null);

  const shown = useMemo(() => {
    const query = q.trim().toLowerCase();
    return reservations.filter((r) => {
      if (statusFilter !== "all" && r.status !== statusFilter) return false;
      if (query && !`${r.reservationCode} ${r.customerName} ${r.petName} ${r.doctorName} ${r.qrToken ?? ""}`.toLowerCase().includes(query)) {
        return false;
      }
      return true;
    });
  }, [reservations, q, statusFilter]);

  const submitQrToken = useCallback(
    async (rawToken: string) => {
      const token = rawToken.trim();
      if (!token || !scanQrUrl) return;
      setScanning(true);
      setScanResult(null);
      try {
        const res = await fetch(scanQrUrl, {
          method: "POST",
          headers: { "Content-Type": "application/json", Accept: "application/json", "X-CSRF-TOKEN": getCsrfToken() },
          body: JSON.stringify({ qr_token: token }),
        });
        const body = await res.json();
        if (!res.ok) {
          throw new Error(String(body?.message || "Token QR gagal divalidasi."));
        }
        setQrInput("");
        setScanResult({ ok: true, msg: String(body.message || "Check-in berhasil.") });
        onUpdated(body.dashboard as AdminBootstrapData, String(body.message || "Check-in QR berhasil."));
      } catch (e) {
        const msg = e instanceof Error ? e.message : "Gagal memindai QR Code.";
        setScanResult({ ok: false, msg });
        toast(msg);
      } finally {
        setScanning(false);
      }
    },
    [scanQrUrl, onUpdated, toast],
  );

  useEffect(() => {
    if (!cameraOpen) return;
    let cancelled = false;
    let stream: MediaStream | null = null;
    let rafId = 0;

    const startCamera = async () => {
      setCameraErr(null);
      const BarcodeCtor = (window as unknown as { BarcodeDetector?: new (opts?: { formats?: string[] }) => { detect: (src: ImageBitmapSource) => Promise<Array<{ rawValue?: string }>> } }).BarcodeDetector;
      if (!navigator.mediaDevices?.getUserMedia) {
        setCameraErr("Browser tidak mendukung akses kamera. Gunakan input token QR di bawah.");
        return;
      }
      if (!BarcodeCtor) {
        setCameraErr("Browser belum mendukung BarcodeDetector otomatis. Gunakan alat pemindai USB atau masukkan token QR manual.");
        return;
      }
      try {
        stream = await navigator.mediaDevices.getUserMedia({ video: { facingMode: "environment" } });
        if (cancelled || !videoRef.current) return;
        videoRef.current.srcObject = stream;
        await videoRef.current.play();
        const detector = new BarcodeCtor({ formats: ["qr_code"] });

        const tick = async () => {
          if (cancelled || !videoRef.current) return;
          try {
            const codes = await detector.detect(videoRef.current);
            const found = codes[0]?.rawValue?.trim();
            if (found) {
              setCameraOpen(false);
              setQrInput(found);
              await submitQrToken(found);
              return;
            }
          } catch {
            /* frame skip */
          }
          rafId = requestAnimationFrame(tick);
        };
        rafId = requestAnimationFrame(tick);
      } catch {
        setCameraErr("Izin kamera ditolak atau kamera tidak ditemukan.");
      }
    };

    startCamera();

    return () => {
      cancelled = true;
      cancelAnimationFrame(rafId);
      stream?.getTracks().forEach((t) => t.stop());
    };
  }, [cameraOpen, submitQrToken]);

  const changeStatus = async (rsv: WorkspaceReservation, status: string) => {
    if (!baseUrl) return;
    setBusyId(rsv.id);
    try {
      const res = await fetch(`${baseUrl}/${rsv.id}/status`, {
        method: "PATCH",
        headers: { "Content-Type": "application/json", Accept: "application/json", "X-CSRF-TOKEN": getCsrfToken() },
        body: JSON.stringify({ status }),
      });
      const body = await res.json();
      if (!res.ok) throw new Error(String(body?.message || "Gagal memperbarui status reservasi."));
      onUpdated(body.dashboard as AdminBootstrapData, String(body.message || "Status reservasi diperbarui."));
    } catch (e) {
      toast(e instanceof Error ? e.message : "Gagal memperbarui status reservasi.");
    } finally {
      setBusyId(null);
    }
  };

  return (
    <div className="grid gap-4 pb-2">
      <section className="cb-pane grid gap-3.5 p-5" aria-label="Pemindai QR Code check-in klinik">
        <div className="flex flex-wrap items-center justify-between gap-3">
          <div className="flex items-center gap-3">
            <span className="grid h-10 w-10 place-items-center rounded-2xl bg-[var(--cb-primary-soft)] text-[var(--cb-primary-ink)]">
              <QrCode size={20} aria-hidden="true" />
            </span>
            <div>
              <h2 className="text-[16px] font-bold">Pemindai QR Code Check-In Klinik</h2>
              <p className="cb-faint text-xs">Konfirmasi kehadiran pasien saat tiba (DP wajib lunas agar QR valid).</p>
            </div>
          </div>
          <button
            type="button"
            onClick={() => setCameraOpen((v) => !v)}
            className="cb-btn cb-btn-sm"
          >
            <Camera size={14} aria-hidden="true" />
            {cameraOpen ? "Tutup Kamera" : "Pindai via Kamera"}
          </button>
        </div>

        {cameraOpen && (
          <div className="cb-well grid gap-2 rounded-2xl p-3">
            {cameraErr ? (
              <p className="text-xs font-semibold" style={{ color: "var(--cb-warn)" }}>{cameraErr}</p>
            ) : (
              <video ref={videoRef} muted playsInline className="mx-auto max-h-56 w-full max-w-md rounded-xl bg-black object-cover" />
            )}
          </div>
        )}

        <form
          onSubmit={(e) => {
            e.preventDefault();
            submitQrToken(qrInput);
          }}
          className="flex flex-wrap gap-2.5"
        >
          <label className="relative flex-1 min-w-[220px]">
            <span className="sr-only">Token QR reservasi</span>
            <ScanLine size={16} className="cb-faint pointer-events-none absolute left-3 top-1/2 -translate-y-1/2" aria-hidden="true" />
            <input
              type="text"
              value={qrInput}
              onChange={(e) => setQrInput(e.target.value)}
              placeholder="Tempel / scan token QR (contoh: CCQR-DEMO-MOCHI-01)..."
              className="cb-input cb-input-pill cb-input-search font-mono text-xs"
              required
            />
          </label>
          <button type="submit" disabled={scanning || !qrInput.trim()} className="cb-btn cb-btn-primary">
            {scanning ? "Memvalidasi..." : "Check-In Sekarang"}
          </button>
        </form>

        {scanResult && (
          <div
            role="status"
            className="rounded-2xl px-4 py-2.5 text-xs font-semibold"
            style={{
              background: scanResult.ok ? "var(--cb-up-soft)" : "var(--cb-down-soft)",
              color: scanResult.ok ? "var(--cb-up)" : "var(--cb-down)",
            }}
          >
            {scanResult.msg}
          </div>
        )}
      </section>

      <div className="cb-pane overflow-hidden">
        <div className="flex flex-wrap items-center gap-2.5 border-b border-[var(--cb-line)] p-4 sm:px-5">
          <label className="relative min-w-[200px] flex-1 max-w-xs">
            <span className="sr-only">Cari reservasi</span>
            <Search size={16} className="cb-faint pointer-events-none absolute left-3 top-1/2 -translate-y-1/2" aria-hidden="true" />
            <input type="search" className="cb-input cb-input-pill cb-input-search" placeholder="Cari kode, hewan, pemilik..." value={q} onChange={(e) => setQ(e.target.value)} />
          </label>

          <select aria-label="Filter status reservasi" className="cb-input cb-input-pill cb-input-auto" value={statusFilter} onChange={(e) => setStatusFilter(e.target.value)}>
            <option value="all">Semua Status ({reservations.length})</option>
            <option value="pending_dp">Menunggu DP</option>
            <option value="confirmed">Terkonfirmasi</option>
            <option value="checked_in">Hadir / Check-In</option>
            <option value="completed">Selesai</option>
            <option value="cancelled">Dibatalkan</option>
          </select>
        </div>

        <div className="overflow-x-auto">
          <table className="w-full border-collapse text-left text-[13px]">
            <thead>
              <tr className="border-b border-[var(--cb-line)] text-[11px] font-bold uppercase tracking-wider text-[var(--cb-muted)]">
                <th className="py-3.5 pl-5 pr-3">Kode &amp; Jadwal</th>
                <th className="px-3 py-3.5">Pasien &amp; Pemilik</th>
                <th className="px-3 py-3.5 max-md:hidden">Dokter &amp; QR</th>
                <th className="px-3 py-3.5">Status</th>
                <th className="py-3.5 pl-3 pr-5 text-right">Kontrol Status</th>
              </tr>
            </thead>
            <tbody>
              {shown.length === 0 ? (
                <tr>
                  <td colSpan={5} className="cb-faint px-5 py-10 text-center text-sm">Belum ada reservasi pada filter ini.</td>
                </tr>
              ) : (
                shown.map((r) => (
                  <tr key={r.id} className="border-b border-[var(--cb-line)] last:border-b-0">
                    <td className="py-3 pl-5 pr-3">
                      <div className="font-bold text-[var(--cb-primary-ink)]">{r.reservationCode}</div>
                      <small className="cb-faint tabular-nums">{r.scheduledAtLabel}</small>
                    </td>
                    <td className="px-3 py-3">
                      <div className="flex items-center gap-2.5">
                        {r.petAvatarUrl && (
                          <img
                            src={r.petAvatarUrl}
                            alt={r.petName}
                            className="h-9 w-9 shrink-0 rounded-full object-cover ring-1 ring-[var(--cb-line)]"
                            loading="lazy"
                          />
                        )}
                        <div className="min-w-0">
                          <div className="font-semibold truncate">{r.petName} ({r.petSpecies})</div>
                          <small className="cb-muted block truncate">{r.customerName}</small>
                        </div>
                      </div>
                    </td>
                    <td className="px-3 py-3 text-xs max-md:hidden">
                      <div className="font-medium">{r.doctorName}</div>
                      <small className="cb-faint font-mono">{r.qrToken ? `QR: ${r.qrToken}` : "QR menunggu DP"}</small>
                    </td>
                    <td className="px-3 py-3">
                      <span
                        className="rounded-full px-2.5 py-0.5 text-[11px] font-bold"
                        style={{
                          background: r.hasPaidDp ? "var(--cb-up-soft)" : "var(--cb-warn-soft)",
                          color: r.hasPaidDp ? "var(--cb-up)" : "var(--cb-warn)",
                        }}
                      >
                        {r.statusLabel}
                      </span>
                      {r.attendedAtLabel && <small className="cb-faint block text-[10px] mt-0.5">Hadir: {r.attendedAtLabel}</small>}
                    </td>
                    <td className="py-3 pl-3 pr-5 text-right">
                      <div className="inline-flex items-center gap-1.5">
                        {r.qrToken && !r.attendedAtLabel && (
                          <button type="button" disabled={scanning} onClick={() => submitQrToken(r.qrToken!)} className="cb-btn cb-btn-sm cb-btn-primary">
                            Check-In
                          </button>
                        )}
                        <select
                          aria-label={`Ubah status ${r.reservationCode}`}
                          disabled={busyId === r.id}
                          value={r.status}
                          onChange={(e) => changeStatus(r, e.target.value)}
                          className="cb-input cb-input-auto py-1 text-xs"
                        >
                          <option value="pending_dp">Menunggu DP</option>
                          <option value="confirmed">Terkonfirmasi</option>
                          <option value="checked_in">Check-In</option>
                          <option value="in_progress">Diperiksa</option>
                          <option value="completed">Selesai</option>
                          <option value="cancelled">Dibatalkan</option>
                        </select>
                      </div>
                    </td>
                  </tr>
                ))
              )}
            </tbody>
          </table>
        </div>
      </div>
    </div>
  );
}

/* =========================================================================
   Payments Verification View & Sheet (Admin · KF-17)
   ========================================================================= */
function AdminPaymentsView({
  payments,
  onOpenVerify,
}: {
  payments: WorkspacePayment[];
  onOpenVerify: (p: WorkspacePayment) => void;
}) {
  const [statusFilter, setStatusFilter] = useState("all");
  const [q, setQ] = useState("");

  const shown = useMemo(() => {
    const query = q.trim().toLowerCase();
    return payments.filter((p) => {
      if (statusFilter !== "all" && p.status !== statusFilter) return false;
      if (query && !`${p.paymentCode} ${p.reservationCode} ${p.customerName} ${p.midtransOrderId ?? ""}`.toLowerCase().includes(query)) {
        return false;
      }
      return true;
    });
  }, [payments, statusFilter, q]);

  return (
    <div className="grid gap-4 pb-2">
      <div className="cb-pane overflow-hidden">
        <div className="flex flex-wrap items-center gap-2.5 border-b border-[var(--cb-line)] p-4 sm:px-5">
          <label className="relative min-w-[200px] flex-1 max-w-xs">
            <span className="sr-only">Cari pembayaran</span>
            <Search size={16} className="cb-faint pointer-events-none absolute left-3 top-1/2 -translate-y-1/2" aria-hidden="true" />
            <input type="search" className="cb-input cb-input-pill cb-input-search" placeholder="Cari kode bayar, reservasi, order ID..." value={q} onChange={(e) => setQ(e.target.value)} />
          </label>
          <select aria-label="Filter status pembayaran" className="cb-input cb-input-pill cb-input-auto" value={statusFilter} onChange={(e) => setStatusFilter(e.target.value)}>
            <option value="all">Semua Pembayaran ({payments.length})</option>
            <option value="pending">Menunggu Pembayaran</option>
            <option value="paid">Lunas</option>
            <option value="failed">Gagal</option>
            <option value="expired">Kedaluwarsa</option>
          </select>
        </div>

        <div className="overflow-x-auto">
          <table className="w-full border-collapse text-left text-[13px]">
            <thead>
              <tr className="border-b border-[var(--cb-line)] text-[11px] font-bold uppercase tracking-wider text-[var(--cb-muted)]">
                <th className="py-3.5 pl-5 pr-3">Kode Pembayaran</th>
                <th className="px-3 py-3.5">Reservasi &amp; Customer</th>
                <th className="px-3 py-3.5">Jenis &amp; Nominal</th>
                <th className="px-3 py-3.5">Status</th>
                <th className="py-3.5 pl-3 pr-5 text-right">Verifikasi Manual</th>
              </tr>
            </thead>
            <tbody>
              {shown.length === 0 ? (
                <tr>
                  <td colSpan={5} className="cb-faint px-5 py-10 text-center text-sm">Belum ada tagihan pembayaran pada filter ini.</td>
                </tr>
              ) : (
                shown.map((p) => (
                  <tr key={p.id} className="border-b border-[var(--cb-line)] last:border-b-0">
                    <td className="py-3 pl-5 pr-3">
                      <div className="font-bold">{p.paymentCode}</div>
                      <small className="cb-faint font-mono text-[11px]">{p.midtransOrderId ?? "-"}</small>
                    </td>
                    <td className="px-3 py-3">
                      <div className="font-semibold text-[var(--cb-primary-ink)]">{p.reservationCode}</div>
                      <small className="cb-muted">{p.customerName}</small>
                    </td>
                    <td className="px-3 py-3">
                      <div className="font-bold tabular-nums">{money(p.amount)}</div>
                      <small className="cb-faint">{p.typeLabel} · {p.paymentChannel ?? "Midtrans Snap"}</small>
                    </td>
                    <td className="px-3 py-3">
                      <span
                        className="rounded-full px-2.5 py-0.5 text-[11px] font-bold"
                        style={{
                          background: p.status === "paid" ? "var(--cb-up-soft)" : p.status === "pending" ? "var(--cb-warn-soft)" : "var(--cb-down-soft)",
                          color: p.status === "paid" ? "var(--cb-up)" : p.status === "pending" ? "var(--cb-warn)" : "var(--cb-down)",
                        }}
                      >
                        {p.statusLabel}
                      </span>
                      {p.verifiedByName && <small className="cb-faint block text-[10px] mt-0.5">Oleh: {p.verifiedByName}</small>}
                    </td>
                    <td className="py-3 pl-3 pr-5 text-right">
                      <button type="button" onClick={() => onOpenVerify(p)} className="cb-btn cb-btn-sm cb-btn-primary">
                        Verifikasi Status
                      </button>
                    </td>
                  </tr>
                ))
              )}
            </tbody>
          </table>
        </div>
      </div>
    </div>
  );
}

function AdminPaymentVerifySheet({
  payment,
  baseUrl,
  onClose,
  onSaved,
  toast,
}: {
  payment: WorkspacePayment | null;
  baseUrl: string | null;
  onClose: () => void;
  onSaved: (dashboard: AdminBootstrapData, msg: string) => void;
  toast: (t: string) => void;
}) {
  const [status, setStatus] = useState("paid");
  const [channel, setChannel] = useState("Transfer Bank / QRIS Manual");
  const [note, setNote] = useState("Verifikasi manual oleh Admin karena webhook belum diterima.");
  const [saving, setSaving] = useState(false);

  useEffect(() => {
    if (!payment) return;
    setStatus(payment.status === "paid" ? "paid" : "paid");
    setChannel(payment.paymentChannel ?? "Transfer Bank / QRIS Manual");
    setNote(payment.verificationNote ?? "Verifikasi manual oleh Admin.");
  }, [payment]);

  const submit = async (e: FormEvent) => {
    e.preventDefault();
    if (!payment || !baseUrl) return;
    setSaving(true);
    try {
      const res = await fetch(`${baseUrl}/${payment.id}/verify`, {
        method: "PATCH",
        headers: { "Content-Type": "application/json", Accept: "application/json", "X-CSRF-TOKEN": getCsrfToken() },
        body: JSON.stringify({
          status,
          payment_channel: channel.trim() || null,
          verification_note: note.trim() || null,
        }),
      });
      const body = await res.json();
      if (!res.ok) throw new Error(String(body?.message || "Gagal memverifikasi pembayaran."));
      onSaved(body.dashboard as AdminBootstrapData, String(body.message || "Pembayaran diperbarui."));
      onClose();
    } catch (e2) {
      toast(e2 instanceof Error ? e2.message : "Gagal memverifikasi pembayaran.");
    } finally {
      setSaving(false);
    }
  };

  return (
    <Sheet
      open={!!payment}
      onClose={onClose}
      title={payment ? `Verifikasi · ${payment.paymentCode}` : "Verifikasi Pembayaran"}
      footer={
        payment && (
          <>
            <button type="button" className="cb-btn cb-btn-ghost" onClick={onClose} disabled={saving}>Batal</button>
            <button type="submit" form="admin-payment-verify-form" className="cb-btn cb-btn-primary" disabled={saving}>
              {saving ? "Memproses..." : "Simpan Status Pembayaran"}
            </button>
          </>
        )
      }
    >
      {payment && (
        <form id="admin-payment-verify-form" onSubmit={submit} className="grid gap-3.5">
          <div className="cb-well rounded-2xl p-3.5 text-xs space-y-1">
            <div className="flex justify-between">
              <span className="cb-faint">Reservasi</span>
              <b>{payment.reservationCode}</b>
            </div>
            <div className="flex justify-between">
              <span className="cb-faint">Customer</span>
              <b>{payment.customerName}</b>
            </div>
            <div className="flex justify-between">
              <span className="cb-faint">Tagihan ({payment.typeLabel})</span>
              <b className="text-[var(--cb-primary-ink)]">{money(payment.amount)}</b>
            </div>
          </div>

          <label className="grid gap-1">
            <span className="cb-muted text-xs font-semibold">Status Pembayaran</span>
            <select className="cb-input" value={status} onChange={(e) => setStatus(e.target.value)}>
              <option value="paid">Lunas (Terbitkan QR jika DP)</option>
              <option value="failed">Gagal</option>
              <option value="expired">Kedaluwarsa</option>
              <option value="cancelled">Dibatalkan</option>
            </select>
          </label>

          <label className="grid gap-1">
            <span className="cb-muted text-xs font-semibold">Kanal Pembayaran</span>
            <input className="cb-input" maxLength={40} value={channel} onChange={(e) => setChannel(e.target.value)} />
          </label>

          <label className="grid gap-1">
            <span className="cb-muted text-xs font-semibold">Catatan Verifikasi Admin</span>
            <input className="cb-input" maxLength={255} value={note} onChange={(e) => setNote(e.target.value)} />
          </label>
        </form>
      )}
    </Sheet>
  );
}

/* =========================================================================
   Unified Operational Reports & Email Notification Logs View (Admin · KF-21)
   ========================================================================= */
function AdminReportsView({
  summary,
  reservations,
  payments,
  stockMovements,
  notificationLogs,
  exportBaseUrl,
}: {
  summary: WorkspaceReportSummary;
  reservations: WorkspaceReservation[];
  payments: WorkspacePayment[];
  stockMovements: WorkspaceStockMovement[];
  notificationLogs: WorkspaceNotificationLog[];
  exportBaseUrl: string | null;
}) {
  return (
    <div className="grid gap-5 pb-2">
      <div className="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div className="cb-tile cb-sky rounded-[22px] p-5">
          <p className="cb-muted text-xs font-semibold">Total Reservasi Klinik</p>
          <p className="mt-1 text-2xl font-bold">{num(summary.reservationsTotal)}</p>
          <small className="cb-faint block mt-1 text-xs">
            Terkonfirmasi {summary.reservationsConfirmed} · Hadir {summary.reservationsCheckedIn} · Selesai {summary.reservationsCompleted}
          </small>
        </div>
        <div className="cb-pane rounded-[22px] p-5">
          <p className="cb-muted text-xs font-semibold">Pemasukan DP &amp; Pelunasan</p>
          <p className="mt-1 text-2xl font-bold text-[var(--cb-up)]">{money(summary.dpRevenueTotal + summary.finalRevenueTotal)}</p>
          <small className="cb-faint block mt-1 text-xs">
            DP {moneyShort(summary.dpRevenueTotal)} · Pelunasan {moneyShort(summary.finalRevenueTotal)}
          </small>
        </div>
        <div className="cb-pane rounded-[22px] p-5">
          <p className="cb-muted text-xs font-semibold">Mutasi Stok Produk</p>
          <p className="mt-1 text-2xl font-bold">{num(summary.stockInTotal + summary.stockOutTotal)} unit</p>
          <small className="cb-faint block mt-1 text-xs">
            Masuk +{summary.stockInTotal} · Keluar -{summary.stockOutTotal}
          </small>
        </div>
        <div className="cb-pane rounded-[22px] p-5">
          <p className="cb-muted text-xs font-semibold">Notifikasi Email</p>
          <p className="mt-1 text-2xl font-bold">{num(summary.emailSentTotal)} terkirim</p>
          <small className="cb-faint block mt-1 text-xs">
            Gagal: {summary.emailFailedTotal}
          </small>
        </div>
      </div>

      {exportBaseUrl && (
        <div className="cb-pane flex flex-wrap items-center justify-between gap-3 p-4 sm:px-5">
          <div>
            <h2 className="text-[15px] font-bold">Ekspor Laporan CSV</h2>
            <p className="cb-faint text-xs">Unduh rekap data untuk arsip operasional BCR Petcare &amp; Shop.</p>
          </div>
          <div className="flex flex-wrap gap-2">
            <a href={`${exportBaseUrl}?type=reservations`} className="cb-btn cb-btn-sm">
              <FileText size={13} aria-hidden="true" />
              CSV Reservasi
            </a>
            <a href={`${exportBaseUrl}?type=payments`} className="cb-btn cb-btn-sm">
              <Wallet size={13} aria-hidden="true" />
              CSV Pembayaran
            </a>
            <a href={`${exportBaseUrl}?type=stock_movements`} className="cb-btn cb-btn-sm">
              <Package size={13} aria-hidden="true" />
              CSV Mutasi Stok
            </a>
            <a href={`${exportBaseUrl}?type=notification_logs`} className="cb-btn cb-btn-sm">
              <Mail size={13} aria-hidden="true" />
              CSV Log Email
            </a>
          </div>
        </div>
      )}

      <div className="grid grid-cols-1 gap-4 lg:grid-cols-2">
        <section className="cb-pane overflow-hidden">
          <div className="border-b border-[var(--cb-line)] px-5 py-3.5">
            <h3 className="text-sm font-bold">Rekap Reservasi Terbaru ({reservations.length})</h3>
          </div>
          <div className="overflow-x-auto">
            <table className="w-full border-collapse text-left text-xs">
              <thead>
                <tr className="border-b border-[var(--cb-line)] text-[10px] font-bold uppercase text-[var(--cb-muted)]">
                  <th className="py-2.5 pl-4 pr-2">Kode</th>
                  <th className="px-2 py-2.5">Pasien</th>
                  <th className="px-2 py-2.5">Jadwal</th>
                  <th className="py-2.5 pl-2 pr-4 text-right">Status</th>
                </tr>
              </thead>
              <tbody>
                {reservations.slice(0, 8).map((r) => (
                  <tr key={r.id} className="border-b border-[var(--cb-line)] last:border-b-0">
                    <td className="py-2.5 pl-4 pr-2 font-bold">{r.reservationCode}</td>
                    <td className="px-2 py-2.5">{r.petName} ({r.customerName})</td>
                    <td className="px-2 py-2.5 cb-faint tabular-nums">{r.scheduledAtLabel}</td>
                    <td className="py-2.5 pl-2 pr-4 text-right font-semibold">{r.statusLabel}</td>
                  </tr>
                ))}
              </tbody>
            </table>
          </div>
        </section>

        <section className="cb-pane overflow-hidden">
          <div className="border-b border-[var(--cb-line)] px-5 py-3.5">
            <h3 className="text-sm font-bold">Log Notifikasi Email ({notificationLogs.length})</h3>
          </div>
          <div className="overflow-x-auto">
            <table className="w-full border-collapse text-left text-xs">
              <thead>
                <tr className="border-b border-[var(--cb-line)] text-[10px] font-bold uppercase text-[var(--cb-muted)]">
                  <th className="py-2.5 pl-4 pr-2">Penerima</th>
                  <th className="px-2 py-2.5">Subjek</th>
                  <th className="px-2 py-2.5">Status</th>
                  <th className="py-2.5 pl-2 pr-4 text-right">Waktu</th>
                </tr>
              </thead>
              <tbody>
                {notificationLogs.length === 0 ? (
                  <tr>
                    <td colSpan={4} className="cb-faint px-4 py-6 text-center">Belum ada notifikasi email dikirim.</td>
                  </tr>
                ) : (
                  notificationLogs.slice(0, 8).map((l) => (
                    <tr key={l.id} className="border-b border-[var(--cb-line)] last:border-b-0">
                      <td className="py-2.5 pl-4 pr-2">
                        <div className="font-semibold truncate max-w-[140px]">{l.recipientEmail}</div>
                        <small className="cb-faint text-[10px]">{l.eventType}</small>
                      </td>
                      <td className="px-2 py-2.5 truncate max-w-[180px]">{l.subject}</td>
                      <td className="px-2 py-2.5">
                        <span
                          className="rounded-full px-2 py-0.5 text-[10px] font-bold"
                          style={{
                            background: l.status === "sent" ? "var(--cb-up-soft)" : "var(--cb-down-soft)",
                            color: l.status === "sent" ? "var(--cb-up)" : "var(--cb-down)",
                          }}
                        >
                          {l.status === "sent" ? "Terkirim" : "Gagal"}
                        </span>
                      </td>
                      <td className="py-2.5 pl-2 pr-4 text-right cb-faint tabular-nums">{l.sentAtLabel}</td>
                    </tr>
                  ))
                )}
              </tbody>
            </table>
          </div>
        </section>
      </div>

      <section className="cb-pane overflow-hidden">
        <div className="border-b border-[var(--cb-line)] px-5 py-3.5">
          <h3 className="text-sm font-bold">Ringkasan Pembayaran &amp; Pergerakan Stok Terakhir</h3>
        </div>
        <div className="grid grid-cols-1 divide-y divide-[var(--cb-line)] lg:grid-cols-2 lg:divide-x lg:divide-y-0">
          <div className="p-4 space-y-2 text-xs">
            <b className="block text-[var(--cb-muted)] uppercase text-[10px]">Pembayaran Terbaru ({payments.length})</b>
            {payments.slice(0, 6).map((p) => (
              <div key={p.id} className="flex items-center justify-between gap-2">
                <span>{p.paymentCode} ({p.typeLabel}) — {p.customerName}</span>
                <span className="font-bold tabular-nums">{money(p.amount)} · {p.statusLabel}</span>
              </div>
            ))}
          </div>
          <div className="p-4 space-y-2 text-xs">
            <b className="block text-[var(--cb-muted)] uppercase text-[10px]">Mutasi Stok Terbaru ({stockMovements.length})</b>
            {stockMovements.slice(0, 6).map((m) => (
              <div key={m.id} className="flex items-center justify-between gap-2">
                <span className="truncate">{m.productName} ({m.typeLabel})</span>
                <span className="font-bold tabular-nums shrink-0">{m.stockBefore} &rarr; {m.stockAfter}</span>
              </div>
            ))}
          </div>
        </div>
      </section>
    </div>
  );
}

/* =========================================================================
   Chatbot References View & Sheet (Admin · Rujukan Dinamis AI)
   ========================================================================= */
function AdminReferencesView({
  references,
  baseUrl,
  onAddReference,
  onEditReference,
  onUpdated,
  toast,
}: {
  references: WorkspaceChatbotReference[];
  baseUrl: string | null;
  onAddReference: () => void;
  onEditReference: (r: WorkspaceChatbotReference) => void;
  onUpdated: (dashboard: AdminBootstrapData, msg: string) => void;
  toast: (t: string) => void;
}) {
  const [q, setQ] = useState("");
  const [petFilter, setPetFilter] = useState("all");
  const [busyId, setBusyId] = useState<number | null>(null);

  const shown = useMemo(() => {
    const query = q.trim().toLowerCase();
    return references.filter((r) => {
      if (petFilter !== "all" && r.petType !== petFilter) return false;
      if (query && !`${r.title} ${r.category} ${r.keywords ?? ""} ${r.content}`.toLowerCase().includes(query)) return false;
      return true;
    });
  }, [references, q, petFilter]);

  const toggleActive = async (ref: WorkspaceChatbotReference) => {
    if (!baseUrl) return;
    setBusyId(ref.id);
    try {
      const res = await fetch(`${baseUrl}/${ref.id}`, {
        method: "PATCH",
        headers: { "Content-Type": "application/json", Accept: "application/json", "X-CSRF-TOKEN": getCsrfToken() },
        body: JSON.stringify({
          title: ref.title,
          category: ref.category,
          pet_type: ref.petType,
          keywords: ref.keywords,
          content: ref.content,
          urgency_hint: ref.urgencyHint,
          is_active: !ref.isActive,
        }),
      });
      const body = await res.json();
      if (!res.ok) throw new Error(String(body?.message || "Gagal memperbarui status rujukan."));
      onUpdated(body.dashboard as AdminBootstrapData, String(body.message || "Status rujukan diperbarui."));
    } catch (e) {
      toast(e instanceof Error ? e.message : "Gagal memperbarui rujukan.");
    } finally {
      setBusyId(null);
    }
  };

  const deleteRef = async (ref: WorkspaceChatbotReference) => {
    if (!baseUrl) return;
    setBusyId(ref.id);
    try {
      const res = await fetch(`${baseUrl}/${ref.id}`, {
        method: "DELETE",
        headers: { Accept: "application/json", "X-CSRF-TOKEN": getCsrfToken() },
      });
      const body = await res.json();
      if (!res.ok) throw new Error(String(body?.message || "Gagal menghapus rujukan."));
      onUpdated(body.dashboard as AdminBootstrapData, String(body.message || "Rujukan dihapus."));
    } catch (e) {
      toast(e instanceof Error ? e.message : "Gagal menghapus rujukan.");
    } finally {
      setBusyId(null);
    }
  };

  return (
    <div className="grid gap-4 pb-2">
      <div className="cb-pane flex flex-wrap items-center justify-between gap-3 p-4 sm:px-5">
        <div className="flex flex-wrap items-center gap-2.5 flex-1">
          <label className="relative min-w-[200px] flex-1 max-w-sm">
            <span className="sr-only">Cari data rujukan chatbot</span>
            <Search size={16} className="cb-faint pointer-events-none absolute left-3 top-1/2 -translate-y-1/2" aria-hidden="true" />
            <input type="search" className="cb-input cb-input-pill cb-input-search" placeholder="Cari gejala, topik, kata kunci..." value={q} onChange={(e) => setQ(e.target.value)} />
          </label>
          <select aria-label="Filter hewan" className="cb-input cb-input-pill cb-input-auto" value={petFilter} onChange={(e) => setPetFilter(e.target.value)}>
            <option value="all">Semua Hewan</option>
            <option value="Kucing & Anjing">Kucing &amp; Anjing</option>
            <option value="Kucing">Kucing</option>
            <option value="Anjing">Anjing</option>
          </select>
        </div>
        <button type="button" onClick={onAddReference} className="cb-btn cb-btn-primary">
          <Plus size={16} aria-hidden="true" />
          Tambah Rujukan AI
        </button>
      </div>

      <div className="grid grid-cols-1 gap-3 md:grid-cols-2">
        {shown.length === 0 ? (
          <div className="cb-pane cb-faint md:col-span-2 px-5 py-10 text-center text-sm">
            Belum ada data rujukan chatbot pada filter ini.
          </div>
        ) : (
          shown.map((ref) => (
            <article key={ref.id} className="cb-pane flex flex-col justify-between gap-3 p-5">
              <div className="space-y-2">
                <div className="flex flex-wrap items-center justify-between gap-2">
                  <div className="flex flex-wrap items-center gap-1.5">
                    <span className="rounded-full bg-[var(--cb-primary-soft)] px-2.5 py-0.5 text-[11px] font-bold text-[var(--cb-primary-ink)]">{ref.category}</span>
                    <span className="cb-well rounded-full px-2.5 py-0.5 text-[11px] font-semibold">{ref.petType}</span>
                    {ref.urgencyHint && (
                      <span className="rounded-full px-2.5 py-0.5 text-[11px] font-bold" style={{ background: "var(--cb-warn-soft)", color: "var(--cb-warn)" }}>
                        Saran: {ref.urgencyHint}
                      </span>
                    )}
                  </div>
                  <span
                    className="rounded-full px-2.5 py-0.5 text-[11px] font-bold"
                    style={{
                      background: ref.isActive ? "var(--cb-up-soft)" : "var(--cb-down-soft)",
                      color: ref.isActive ? "var(--cb-up)" : "var(--cb-down)",
                    }}
                  >
                    {ref.isActive ? "Aktif" : "Nonaktif"}
                  </span>
                </div>
                <h3 className="text-[15px] font-bold">{ref.title}</h3>
                <p className="cb-muted text-xs leading-relaxed">{ref.content}</p>
                {ref.keywords && (
                  <p className="cb-faint text-[11px]">
                    <b>Kata kunci:</b> {ref.keywords}
                  </p>
                )}
              </div>

              <div className="flex flex-wrap items-center justify-between gap-2 border-t border-[var(--cb-line)] pt-2.5">
                <small className="cb-faint text-[11px]">Diperbarui: {ref.updatedByName}</small>
                <div className="inline-flex items-center gap-1.5">
                  <button type="button" disabled={busyId === ref.id} onClick={() => toggleActive(ref)} className="cb-btn cb-btn-sm">
                    {ref.isActive ? "Nonaktifkan" : "Aktifkan"}
                  </button>
                  <button type="button" disabled={busyId === ref.id} onClick={() => onEditReference(ref)} className="cb-btn cb-btn-sm">
                    <Pencil size={13} aria-hidden="true" />
                    Ubah
                  </button>
                  <button type="button" disabled={busyId === ref.id} onClick={() => deleteRef(ref)} aria-label={`Hapus ${ref.title}`} className="cb-btn cb-btn-sm cb-btn-danger">
                    <Trash2 size={13} aria-hidden="true" />
                  </button>
                </div>
              </div>
            </article>
          ))
        )}
      </div>
    </div>
  );
}

function AdminReferenceFormSheet({
  open,
  reference,
  categories,
  storeUrl,
  baseUrl,
  onClose,
  onSaved,
  toast,
}: {
  open: boolean;
  reference: WorkspaceChatbotReference | null;
  categories: string[];
  storeUrl: string | null;
  baseUrl: string | null;
  onClose: () => void;
  onSaved: (dashboard: AdminBootstrapData, msg: string) => void;
  toast: (t: string) => void;
}) {
  const [title, setTitle] = useState("");
  const [category, setCategory] = useState(categories[0] ?? "Pencernaan");
  const [petType, setPetType] = useState("Kucing & Anjing");
  const [keywords, setKeywords] = useState("");
  const [content, setContent] = useState("");
  const [urgencyHint, setUrgencyHint] = useState("");
  const [isActive, setIsActive] = useState(true);
  const [saving, setSaving] = useState(false);
  const [err, setErr] = useState<string | null>(null);

  useEffect(() => {
    if (!open) return;
    setErr(null);
    if (reference) {
      setTitle(reference.title);
      setCategory(reference.category);
      setPetType(reference.petType);
      setKeywords(reference.keywords ?? "");
      setContent(reference.content);
      setUrgencyHint(reference.urgencyHint ?? "");
      setIsActive(reference.isActive);
    } else {
      setTitle("");
      setCategory(categories[0] ?? "Pencernaan");
      setPetType("Kucing & Anjing");
      setKeywords("");
      setContent("");
      setUrgencyHint("");
      setIsActive(true);
    }
  }, [open, reference, categories]);

  const submit = async (e: FormEvent) => {
    e.preventDefault();
    const url = reference ? (baseUrl ? `${baseUrl}/${reference.id}` : null) : storeUrl;
    if (!url) return;
    setErr(null);
    setSaving(true);
    try {
      const res = await fetch(url, {
        method: reference ? "PATCH" : "POST",
        headers: { "Content-Type": "application/json", Accept: "application/json", "X-CSRF-TOKEN": getCsrfToken() },
        body: JSON.stringify({
          title: title.trim(),
          category: category.trim(),
          pet_type: petType,
          keywords: keywords.trim() || null,
          content: content.trim(),
          urgency_hint: urgencyHint || null,
          is_active: isActive,
        }),
      });
      const body = await res.json();
      if (!res.ok) {
        const firstErr = body?.errors && typeof body.errors === "object" ? Object.values(body.errors).flat()[0] : null;
        throw new Error(String(firstErr || body?.message || "Gagal menyimpan rujukan chatbot."));
      }
      onSaved(body.dashboard as AdminBootstrapData, String(body.message || "Rujukan chatbot tersimpan."));
      onClose();
    } catch (e2) {
      const msg = e2 instanceof Error ? e2.message : "Gagal menyimpan rujukan chatbot.";
      setErr(msg);
      toast(msg);
    } finally {
      setSaving(false);
    }
  };

  return (
    <Sheet
      open={open}
      onClose={onClose}
      title={reference ? `Edit Rujukan · ${reference.title}` : "Tambah Data Rujukan Chatbot"}
      footer={
        <>
          <button type="button" className="cb-btn cb-btn-ghost" onClick={onClose} disabled={saving}>Batal</button>
          <button type="submit" form="admin-ref-form" className="cb-btn cb-btn-primary" disabled={saving}>
            {saving ? "Menyimpan..." : "Simpan Rujukan"}
          </button>
        </>
      }
    >
      <form id="admin-ref-form" onSubmit={submit} className="grid gap-3.5">
        {err && <div role="alert" className="rounded-2xl px-3.5 py-2.5 text-xs font-semibold" style={{ background: "var(--cb-down-soft)", color: "var(--cb-down)" }}>{err}</div>}
        <label className="grid gap-1">
          <span className="cb-muted text-xs font-semibold">Judul Rujukan</span>
          <input className="cb-input" maxLength={150} value={title} onChange={(e) => setTitle(e.target.value)} required placeholder="Misal: Susah Kencing / FLUTD Kucing" />
        </label>
        <div className="grid grid-cols-2 gap-3">
          <label className="grid gap-1">
            <span className="cb-muted text-xs font-semibold">Kategori</span>
            <input className="cb-input" maxLength={80} list="ref-categories" value={category} onChange={(e) => setCategory(e.target.value)} required />
            <datalist id="ref-categories">
              {categories.map((c) => <option key={c} value={c} />)}
            </datalist>
          </label>
          <label className="grid gap-1">
            <span className="cb-muted text-xs font-semibold">Jenis Hewan</span>
            <select className="cb-input" value={petType} onChange={(e) => setPetType(e.target.value)}>
              <option value="Kucing & Anjing">Kucing &amp; Anjing</option>
              <option value="Kucing">Kucing</option>
              <option value="Anjing">Anjing</option>
            </select>
          </label>
        </div>
        <div className="grid grid-cols-2 gap-3">
          <label className="grid gap-1">
            <span className="cb-muted text-xs font-semibold">Saran Urgensi Default</span>
            <select className="cb-input" value={urgencyHint} onChange={(e) => setUrgencyHint(e.target.value)}>
              <option value="">Otomatis oleh AI</option>
              <option value="DARURAT">DARURAT</option>
              <option value="SEGERA">SEGERA</option>
              <option value="PANTAU">PANTAU</option>
            </select>
          </label>
          <label className="flex items-center gap-2 pt-5 text-xs font-semibold">
            <input type="checkbox" checked={isActive} onChange={(e) => setIsActive(e.target.checked)} className="rounded" />
            Aktif dipakai chatbot
          </label>
        </div>
        <label className="grid gap-1">
          <span className="cb-muted text-xs font-semibold">Kata Kunci Pencocokan (pisahkan koma)</span>
          <input className="cb-input" maxLength={1000} value={keywords} onChange={(e) => setKeywords(e.target.value)} placeholder="muntah, diare, tidak mau makan" />
        </label>
        <label className="grid gap-1">
          <span className="cb-muted text-xs font-semibold">Isi Rujukan Klinis Klinik</span>
          <textarea rows={4} className="cb-textarea" maxLength={4000} value={content} onChange={(e) => setContent(e.target.value)} required placeholder="Panduan klinis resmi yang akan dijadikan konteks jawaban AI..." />
        </label>
      </form>
    </Sheet>
  );
}

/* =========================================================================
   Users / Kelola Pengguna View & Sheet (KF-15)
   ========================================================================= */
function UsersView({
  users,
  allowedRoles,
  currentUserId,
  usersBaseUrl,
  onAddUser,
  onEditUser,
  onUsersUpdated,
  toast,
}: {
  users: WorkspaceManagedUser[];
  allowedRoles: { value: UserRole; label: string }[];
  currentUserId: number;
  usersBaseUrl: string | null;
  onAddUser: () => void;
  onEditUser: (u: WorkspaceManagedUser) => void;
  onUsersUpdated: (dashboard: AdminBootstrapData, message: string) => void;
  toast: (t: string) => void;
}) {
  const [q, setQ] = useState("");
  const [roleFilter, setRoleFilter] = useState<string>("all");
  const [statusFilter, setStatusFilter] = useState<string>("all");
  const [togglingId, setTogglingId] = useState<number | null>(null);

  const shown = useMemo(() => {
    const query = q.trim().toLowerCase();
    return users.filter((u) => {
      if (roleFilter !== "all" && u.role !== roleFilter) return false;
      if (statusFilter === "active" && !u.isActive) return false;
      if (statusFilter === "inactive" && u.isActive) return false;
      if (query && !`${u.name} ${u.email} ${u.phone ?? ""} ${u.roleLabel}`.toLowerCase().includes(query)) return false;
      return true;
    });
  }, [users, q, roleFilter, statusFilter]);

  const handleToggleActive = async (u: WorkspaceManagedUser) => {
    if (!usersBaseUrl || u.id === currentUserId) return;
    setTogglingId(u.id);
    try {
      const res = await fetch(`${usersBaseUrl}/${u.id}/toggle-active`, {
        method: "PATCH",
        headers: {
          Accept: "application/json",
          "X-CSRF-TOKEN": getCsrfToken(),
        },
      });
      const body = await res.json();
      if (!res.ok) {
        throw new Error(String(body?.message || "Gagal memperbarui status pengguna."));
      }
      onUsersUpdated(body.dashboard as AdminBootstrapData, String(body.message || "Status pengguna diperbarui."));
    } catch (err) {
      toast(err instanceof Error ? err.message : "Gagal memperbarui status pengguna.");
    } finally {
      setTogglingId(null);
    }
  };

  return (
    <div className="flex flex-col gap-4">
      <div className="grid grid-cols-2 gap-4 max-sm:gap-2.5 sm:grid-cols-4">
        <div className="cb-tile cb-sky rounded-[22px] px-5 py-4">
          <p className="cb-muted text-xs font-semibold">Total Pengguna</p>
          <p className="mt-1 text-2xl font-bold">{num(users.length)}</p>
        </div>
        <div className="cb-pane rounded-[22px] px-5 py-4">
          <p className="cb-muted text-xs font-semibold">Akun Aktif</p>
          <p className="mt-1 text-2xl font-bold">{num(users.filter((u) => u.isActive).length)}</p>
        </div>
        <div className="cb-pane rounded-[22px] px-5 py-4">
          <p className="cb-muted text-xs font-semibold">Dokter Hewan</p>
          <p className="mt-1 text-2xl font-bold">{num(users.filter((u) => u.role === "dokter").length)}</p>
        </div>
        <div className="cb-pane rounded-[22px] px-5 py-4">
          <p className="cb-muted text-xs font-semibold">Akun Nonaktif</p>
          <p className="mt-1 text-2xl font-bold">{num(users.filter((u) => !u.isActive).length)}</p>
        </div>
      </div>

      <div className="flex flex-wrap items-center gap-2.5">
        <label className="relative min-w-0 flex-[1_1_220px] sm:max-w-[280px]">
          <span className="sr-only">Cari pengguna</span>
          <Search size={16} className="cb-faint pointer-events-none absolute left-3 top-1/2 -translate-y-1/2" aria-hidden="true" />
          <input id="users-search" name="users_search" type="search" className="cb-input cb-input-pill cb-input-search" placeholder="Cari nama, email, telepon..." value={q} onChange={(e) => setQ(e.target.value)} />
        </label>

        <select id="users-role-filter" name="users_role_filter" className="cb-input cb-input-pill cb-input-auto min-w-[155px]" value={roleFilter} onChange={(e) => setRoleFilter(e.target.value)} aria-label="Filter peran">
          <option value="all">Semua Peran</option>
          {allowedRoles.map((r) => (
            <option key={r.value} value={r.value}>{r.label}</option>
          ))}
        </select>

        <select id="users-status-filter" name="users_status_filter" className="cb-input cb-input-pill cb-input-auto min-w-[140px]" value={statusFilter} onChange={(e) => setStatusFilter(e.target.value)} aria-label="Filter status">
          <option value="all">Semua Status</option>
          <option value="active">Aktif</option>
          <option value="inactive">Nonaktif</option>
        </select>

        <button type="button" onClick={onAddUser} className="cb-btn cb-btn-primary ml-auto">
          <UserPlus size={16} aria-hidden="true" />
          Tambah Pengguna
        </button>
      </div>

      <div className="cb-pane overflow-hidden">
        <div className="cb-scroll overflow-x-auto">
          <table className="w-full border-collapse text-[13.5px]">
            <thead>
              <tr className="cb-muted bg-[var(--cb-surface-2)] text-left text-xs">
                <th scope="col" className="border-b border-[var(--cb-line)] py-2.5 pl-5 pr-3.5 font-semibold">Pengguna</th>
                <th scope="col" className="border-b border-[var(--cb-line)] px-3.5 py-2.5 font-semibold">Peran</th>
                <th scope="col" className="border-b border-[var(--cb-line)] px-3.5 py-2.5 font-semibold">Status &amp; Verifikasi</th>
                <th scope="col" className="border-b border-[var(--cb-line)] px-3.5 py-2.5 font-semibold max-md:hidden">Terdaftar</th>
                <th scope="col" className="border-b border-[var(--cb-line)] py-2.5 pl-3.5 pr-5 text-right font-semibold">Aksi</th>
              </tr>
            </thead>
            <tbody>
              {shown.length === 0 ? (
                <tr>
                  <td colSpan={5} className="cb-faint px-5 py-10 text-center text-xs">Tidak ada pengguna yang sesuai dengan pencarian.</td>
                </tr>
              ) : (
                shown.map((u) => {
                  const isSelf = u.id === currentUserId;
                  return (
                    <tr key={u.id} className="border-b border-[var(--cb-line)] last:border-b-0">
                      <td className="py-3 pl-5 pr-3.5">
                        <div className="flex items-center gap-3">
                          <Avatar initials={initialsOf(u.name) || "CC"} hue={u.hue} size={36} />
                          <div className="min-w-0">
                            <p className="truncate font-semibold">{u.name} {isSelf && <span className="cb-faint text-xs font-normal">(Anda)</span>}</p>
                            <p className="cb-faint truncate text-xs">{u.email}{u.phone ? ` · ${u.phone}` : ""}</p>
                          </div>
                        </div>
                      </td>
                      <td className="px-3.5 py-3">
                        <span className="inline-flex rounded-full bg-[var(--cb-primary-soft)] px-2.5 py-0.5 text-[11px] font-bold text-[var(--cb-primary-ink)]">
                          {u.roleLabel}
                        </span>
                      </td>
                      <td className="px-3.5 py-3">
                        <div className="flex flex-wrap gap-1.5">
                          <span
                            className="rounded-full px-2.5 py-0.5 text-[11px] font-bold"
                            style={{
                              background: u.isActive ? "var(--cb-up-soft)" : "var(--cb-down-soft)",
                              color: u.isActive ? "var(--cb-up)" : "var(--cb-down)",
                            }}
                          >
                            {u.isActive ? "Aktif" : "Nonaktif"}
                          </span>
                          {u.hasGoogle && (
                            <span className="cb-well rounded-full px-2.5 py-0.5 text-[11px] font-semibold">Google</span>
                          )}
                          <span className="cb-well rounded-full px-2.5 py-0.5 text-[11px] font-semibold">
                            {u.isVerified ? "Terverifikasi" : "Belum Verifikasi"}
                          </span>
                        </div>
                      </td>
                      <td className="cb-faint px-3.5 py-3 text-xs max-md:hidden">{u.createdAtLabel}</td>
                      <td className="py-3 pl-3.5 pr-5 text-right">
                        <div className="inline-flex items-center gap-1.5">
                          <button type="button" onClick={() => onEditUser(u)} className="cb-btn cb-btn-sm">
                            <Pencil size={13} aria-hidden="true" />
                            Ubah
                          </button>
                          <button
                            type="button"
                            disabled={isSelf || togglingId === u.id}
                            onClick={() => handleToggleActive(u)}
                            className={`cb-btn cb-btn-sm disabled:cursor-not-allowed disabled:opacity-40 ${u.isActive ? "cb-btn-danger" : ""}`}
                          >
                            {u.isActive ? <UserX size={13} aria-hidden="true" /> : <UserCheck size={13} aria-hidden="true" />}
                            {u.isActive ? "Nonaktifkan" : "Aktifkan"}
                          </button>
                        </div>
                      </td>
                    </tr>
                  );
                })
              )}
            </tbody>
          </table>
        </div>
      </div>
    </div>
  );
}

function UserFormSheet({
  open,
  mode,
  managedUser,
  allowedRoles,
  currentUserId,
  storeUrl,
  baseUrl,
  onClose,
  onSaved,
  toast,
}: {
  open: boolean;
  mode: "create" | "edit";
  managedUser: WorkspaceManagedUser | null;
  allowedRoles: { value: UserRole; label: string }[];
  currentUserId: number;
  storeUrl: string | null;
  baseUrl: string | null;
  onClose: () => void;
  onSaved: (dashboard: AdminBootstrapData, message: string) => void;
  toast: (t: string) => void;
}) {
  const [name, setName] = useState("");
  const [email, setEmail] = useState("");
  const [phone, setPhone] = useState("");
  const [role, setRole] = useState<UserRole>("customer");
  const [password, setPassword] = useState("");
  const [passwordConfirmation, setPasswordConfirmation] = useState("");
  const [isActive, setIsActive] = useState(true);
  const [saving, setSaving] = useState(false);
  const [errorMsg, setErrorMsg] = useState<string | null>(null);

  useEffect(() => {
    if (!open) return;
    setErrorMsg(null);
    setPassword("");
    setPasswordConfirmation("");
    if (mode === "edit" && managedUser) {
      setName(managedUser.name);
      setEmail(managedUser.email);
      setPhone(managedUser.phone ?? "");
      setRole(managedUser.role);
      setIsActive(managedUser.isActive);
    } else {
      setName("");
      setEmail("");
      setPhone("");
      setRole("customer");
      setIsActive(true);
    }
  }, [open, mode, managedUser]);

  const isSelf = mode === "edit" && managedUser?.id === currentUserId;

  const handleSubmit = async (e: FormEvent) => {
    e.preventDefault();
    setErrorMsg(null);
    const url = mode === "edit" && managedUser && baseUrl ? `${baseUrl}/${managedUser.id}` : storeUrl;
    if (!url) return;

    const payload: Record<string, unknown> = {
      name: name.trim(),
      email: email.trim(),
      phone: phone.trim() || null,
      role,
      is_active: isActive,
    };
    if (mode === "create" || password !== "") {
      payload.password = password;
      payload.password_confirmation = passwordConfirmation;
    }

    setSaving(true);
    try {
      const res = await fetch(url, {
        method: mode === "edit" ? "PATCH" : "POST",
        headers: {
          "Content-Type": "application/json",
          Accept: "application/json",
          "X-CSRF-TOKEN": getCsrfToken(),
        },
        body: JSON.stringify(payload),
      });
      const body = await res.json();
      if (!res.ok) {
        const firstErr =
          body?.errors && typeof body.errors === "object"
            ? Object.values(body.errors).flat()[0]
            : null;
        throw new Error(String(firstErr || body?.message || "Gagal menyimpan data pengguna."));
      }
      onSaved(body.dashboard as AdminBootstrapData, String(body.message || "Data pengguna disimpan."));
      onClose();
    } catch (err) {
      const msg = err instanceof Error ? err.message : "Gagal menyimpan pengguna.";
      setErrorMsg(msg);
      toast(msg);
    } finally {
      setSaving(false);
    }
  };

  return (
    <Sheet
      open={open}
      onClose={onClose}
      title={mode === "edit" ? "Ubah Pengguna" : "Tambah Pengguna Baru"}
      footer={
        <>
          <button type="button" className="cb-btn cb-btn-ghost" onClick={onClose} disabled={saving}>
            Batal
          </button>
          <button type="submit" form="admin-user-form" className="cb-btn cb-btn-primary disabled:opacity-45" disabled={saving}>
            {saving ? "Menyimpan..." : mode === "edit" ? "Simpan Perubahan" : "Simpan Pengguna"}
          </button>
        </>
      }
    >
      <form id="admin-user-form" onSubmit={handleSubmit} className="grid gap-4">
        {errorMsg && (
          <div role="alert" className="rounded-2xl px-3.5 py-2.5 text-xs font-semibold" style={{ background: "var(--cb-down-soft)", color: "var(--cb-down)" }}>
            {errorMsg}
          </div>
        )}

        <label className="grid gap-1.5">
          <span className="cb-muted text-xs font-semibold">Nama Lengkap</span>
          <input id="user-form-name" name="name" className="cb-input" value={name} onChange={(e) => setName(e.target.value)} maxLength={255} required />
        </label>

        <label className="grid gap-1.5">
          <span className="cb-muted text-xs font-semibold">Email</span>
          <input id="user-form-email" name="email" type="email" className="cb-input" value={email} onChange={(e) => setEmail(e.target.value)} maxLength={255} required />
        </label>

        <div className="grid grid-cols-2 gap-3">
          <label className="grid gap-1.5">
            <span className="cb-muted text-xs font-semibold">Nomor Telepon (Opsional)</span>
            <input id="user-form-phone" name="phone" className="cb-input" placeholder="08..." value={phone} onChange={(e) => setPhone(e.target.value)} maxLength={30} />
          </label>

          <label className="grid gap-1.5">
            <span className="cb-muted text-xs font-semibold">Peran Pengguna</span>
            <select id="user-form-role" name="role" className="cb-input" value={role} disabled={isSelf} onChange={(e) => setRole(e.target.value as UserRole)}>
              {allowedRoles.map((r) => (
                <option key={r.value} value={r.value}>{r.label}</option>
              ))}
            </select>
          </label>
        </div>

        <div className="grid grid-cols-2 gap-3">
          <label className="grid gap-1.5">
            <span className="cb-muted text-xs font-semibold">{mode === "edit" ? "Kata Sandi Baru (Opsional)" : "Kata Sandi"}</span>
            <input id="user-form-password" name="password" type="password" className="cb-input" value={password} onChange={(e) => setPassword(e.target.value)} required={mode === "create"} minLength={8} />
          </label>

          <label className="grid gap-1.5">
            <span className="cb-muted text-xs font-semibold">Konfirmasi Kata Sandi</span>
            <input id="user-form-password-confirm" name="password_confirmation" type="password" className="cb-input" value={passwordConfirmation} onChange={(e) => setPasswordConfirmation(e.target.value)} required={mode === "create" || password !== ""} minLength={8} />
          </label>
        </div>

        <label className="inline-flex items-center gap-2 text-xs font-semibold">
          <input id="user-form-active" type="checkbox" checked={isActive} disabled={isSelf} onChange={(e) => setIsActive(e.target.checked)} />
          <span>Akun aktif (dapat masuk ke sistem)</span>
        </label>
      </form>
    </Sheet>
  );
}

/* =========================================================================
   Settings View (Profil & Tampilan Workspace Admin)
   ========================================================================= */
const PALETTE_OPTS: { id: CorbelPalette; label: string; sw: string[] }[] = [
  { id: "catcare", label: "BCR Petcare", sw: ["#6e56cf", "#e9e5ff", "#b7ebd6", "#232142"] },
  { id: "pastel", label: "Pastel", sw: ["#a9d2f1", "#a7e1ca", "#f1e08f", "#f6b4a3"] },
  { id: "mono", label: "Mono", sw: ["#121212", "#ffffff", "#e2e2de", "#a6a6a1"] },
  { id: "ocean", label: "Ocean", sw: ["#173f5f", "#9fcbef", "#9fdce0", "#8fc6d6"] },
  { id: "sage", label: "Sage", sw: ["#234a3a", "#bfe0c4", "#ece2a8", "#e9c9a7"] },
];

function PalettePicker({ value, onChange }: { value: CorbelPalette; onChange: (p: CorbelPalette) => void }) {
  return (
    <div role="radiogroup" aria-label="Palet warna" className="grid w-full grid-cols-2 gap-2 sm:w-auto sm:grid-cols-3 lg:grid-cols-5">
      {PALETTE_OPTS.map((p) => {
        const on = p.id === value;
        return (
          <button
            key={p.id}
            type="button"
            role="radio"
            aria-checked={on}
            onClick={() => onChange(p.id)}
            className={`relative flex items-center gap-2.5 rounded-[14px] p-2 pr-3.5 text-[13px] font-semibold transition ${on ? "bg-[var(--cb-glass-3)] shadow-[inset_0_0_0_1.5px_var(--cb-text)]" : "bg-[var(--cb-glass-2)] shadow-[inset_0_0_0_1px_var(--cb-line-2)] hover:bg-[var(--cb-glass-3)]"}`}
          >
            <span aria-hidden="true" className="grid h-8 w-8 flex-none grid-cols-2 overflow-hidden rounded-[10px] shadow-[inset_0_0_0_1px_rgba(0,0,0,.08)]">
              {p.sw.map((c) => (
                <i key={c} style={{ background: c }} />
              ))}
            </span>
            {p.label}
            {on && (
              <span aria-hidden="true" className="ml-auto grid h-[18px] w-[18px] place-items-center rounded-full bg-[var(--cb-pill)] text-[var(--cb-on-pill)]">
                <Check size={11} strokeWidth={3} />
              </span>
            )}
          </button>
        );
      })}
    </div>
  );
}

function SettingsView({
  theme,
  palette,
  onTheme,
  onPalette,
  user,
  storeName,
  profileUrl,
  onUserUpdated,
  toast,
}: {
  theme: CorbelTheme;
  palette: CorbelPalette;
  onTheme: (t: CorbelTheme, el?: HTMLElement | null) => void;
  onPalette: (p: CorbelPalette) => void;
  user: AdminBootstrapData["user"];
  storeName: string;
  profileUrl: string;
  onUserUpdated: (u: AdminBootstrapData["user"]) => void;
  toast: (t: string) => void;
}) {
  const [name, setName] = useState(user.name);
  const [email, setEmail] = useState(user.email);
  const [saving, setSaving] = useState(false);
  const [err, setErr] = useState<string | null>(null);

  useEffect(() => {
    setName(user.name);
    setEmail(user.email);
  }, [user]);

  const dirty = name.trim() !== user.name || email.trim() !== user.email;

  const saveProfile = async (e: FormEvent) => {
    e.preventDefault();
    setErr(null);
    setSaving(true);
    try {
      const res = await fetch(profileUrl, {
        method: "PATCH",
        headers: {
          "Content-Type": "application/json",
          Accept: "application/json",
          "X-CSRF-TOKEN": getCsrfToken(),
        },
        body: JSON.stringify({ name: name.trim(), email: email.trim() }),
      });
      const body = await res.json();
      if (!res.ok) {
        const firstErr =
          body?.errors && typeof body.errors === "object"
            ? Object.values(body.errors).flat()[0]
            : null;
        throw new Error(String(firstErr || body?.message || "Gagal memperbarui profil."));
      }
      onUserUpdated(body.user as AdminBootstrapData["user"]);
      toast("Profil berhasil disimpan");
    } catch (e2) {
      const msg = e2 instanceof Error ? e2.message : "Gagal menyimpan profil.";
      setErr(msg);
      toast(msg);
    } finally {
      setSaving(false);
    }
  };

  return (
    <div className="grid gap-4 pb-2">
      <section className="cb-pane grid gap-[18px] p-4 sm:px-[22px] sm:py-5">
        <header>
          <h2 className="text-[17px] font-semibold tracking-[-0.01em]">Profil Petugas</h2>
          <p className="cb-faint mt-0.5 text-[13px]">Identitas akun yang tercatat pada setiap struk dan laporan transaksi.</p>
        </header>

        <div className="flex items-center gap-3.5">
          <Avatar initials={initialsOf(name) || "CC"} hue={252} size={56} />
          <span className="grid min-w-0">
            <b className="truncate text-[16px] font-semibold">{name || " "}</b>
            <small className="cb-faint text-[12.5px]">
              {user.roleLabel} · {storeName}
            </small>
          </span>
        </div>

        {err && (
          <div role="alert" className="rounded-xl px-3 py-2 text-xs font-semibold" style={{ background: "var(--cb-down-soft)", color: "var(--cb-down)" }}>
            {err}
          </div>
        )}

        <form onSubmit={saveProfile} className="grid gap-3.5 sm:grid-cols-2">
          <label className="grid gap-1.5">
            <span className="cb-muted text-[12.5px] font-semibold">Nama Lengkap</span>
            <input id="settings-profile-name" name="name" autoComplete="name" className="cb-input" value={name} maxLength={255} onChange={(e) => setName(e.target.value)} required />
          </label>
          <label className="grid gap-1.5">
            <span className="cb-muted text-[12.5px] font-semibold">Email</span>
            <input id="settings-profile-email" name="email" autoComplete="email" className="cb-input" type="email" value={email} maxLength={255} onChange={(e) => setEmail(e.target.value)} required />
          </label>
          <label className="grid gap-1.5">
            <span className="cb-muted text-[12.5px] font-semibold">Role Akses</span>
            <input id="settings-profile-role" name="role_label" className="cb-input cb-muted" value={user.roleLabel} readOnly aria-readonly="true" />
          </label>
          <div className="flex items-end justify-end gap-2 sm:col-span-2">
            {dirty && (
              <button
                type="button"
                className="cb-btn cb-btn-ghost cb-btn-sm"
                onClick={() => {
                  setName(user.name);
                  setEmail(user.email);
                  setErr(null);
                }}
              >
                Batal
              </button>
            )}
            <button type="submit" disabled={!dirty || saving} className="cb-btn cb-btn-primary cb-btn-sm disabled:opacity-45">
              {saving ? "Menyimpan..." : "Simpan Profil"}
            </button>
          </div>
        </form>
      </section>

      <section className="cb-pane grid gap-[18px] p-4 sm:px-[22px] sm:py-5">
        <header>
          <h2 className="text-[17px] font-semibold tracking-[-0.01em]">Tampilan Antarmuka</h2>
          <p className="cb-faint mt-0.5 text-[13px]">Langsung diterapkan dengan transisi halus dan tersimpan di perangkat ini.</p>
        </header>

        <div className="flex flex-wrap items-center justify-between gap-4">
          <span className="grid gap-px">
            <b className="font-semibold">Tema</b>
            <small className="cb-faint text-[12.5px]">Mode gelap membantu mengurangi silau saat operasional malam.</small>
          </span>
          <Segmented<CorbelTheme>
            items={[
              { id: "light", label: "Terang" },
              { id: "dark", label: "Gelap" },
            ]}
            value={theme}
            label="Tema"
            onChange={(t) => onTheme(t, document.activeElement instanceof HTMLElement ? document.activeElement : null)}
          />
        </div>

        <div className="flex flex-wrap items-center justify-between gap-4 border-t border-[var(--cb-line)] pt-4">
          <span className="grid gap-px">
            <b className="font-semibold">Palet Warna</b>
            <small className="cb-faint text-[12.5px]">BCR Petcare Purple sebagai identitas utama atau pilih varian tema lainnya.</small>
          </span>
          <PalettePicker value={palette} onChange={onPalette} />
        </div>
      </section>
    </div>
  );
}

/* =========================================================================
   Main Shell: AdminWorkspace
   ========================================================================= */
const ALL_TABS: TabId[] = ["dashboard", "pos", "products", "orders", "schedules", "reservations", "payments", "references", "reports", "users"];

export default function AdminWorkspace({ initialData }: { initialData: AdminBootstrapData }) {
  const reduce = useReducedMotion();
  const rootRef = useRef<HTMLDivElement>(null);
  const mainRef = useRef<HTMLElement>(null);

  const [data, setData] = useState<AdminBootstrapData>(initialData);
  const posEnabled = Boolean(data.posEnabled);
  const canManageUsers = Boolean(data.user.canManageUsers);

  const visibleTabs = useMemo(
    () =>
      ALL_TABS.filter((id) => {
        if ((id === "pos" || id === "orders") && !posEnabled) return false;
        if ((id === "users" || id === "schedules" || id === "reservations" || id === "payments" || id === "references" || id === "reports") && !canManageUsers) return false;
        return true;
      }),
    [posEnabled, canManageUsers],
  );

  const [view, setView] = useState<View>(initialData.initialTab ?? "dashboard");
  const [openOrderId, setOpenOrderId] = useState<number | null>(initialData.initialOrderId ?? null);
  const [preselectedProductId, setPreselectedProductId] = useState<number | null>(null);
  const [productModal, setProductModal] = useState<"create" | "edit" | null>(
    initialData.initialProductModal === "create"
      ? "create"
      : initialData.initialEditProductId
        ? "edit"
        : null,
  );
  const [editingProduct, setEditingProduct] = useState<WorkspaceProduct | null>(() =>
    initialData.initialEditProductId
      ? initialData.products.find((p) => p.id === initialData.initialEditProductId) ?? null
      : null,
  );
  const [deletingProduct, setDeletingProduct] = useState<WorkspaceProduct | null>(null);
  const [adjustingStockProduct, setAdjustingStockProduct] = useState<WorkspaceProduct | null>(null);
  const [userModal, setUserModal] = useState<"create" | "edit" | null>(null);
  const [editingUser, setEditingUser] = useState<WorkspaceManagedUser | null>(null);
  const [scheduleModalOpen, setScheduleModalOpen] = useState(false);
  const [editingSchedule, setEditingSchedule] = useState<WorkspacePracticeSchedule | null>(null);
  const [referenceModalOpen, setReferenceModalOpen] = useState(false);
  const [editingReference, setEditingReference] = useState<WorkspaceChatbotReference | null>(null);
  const [verifyingPayment, setVerifyingPayment] = useState<WorkspacePayment | null>(null);
  const [bell, setBell] = useState(false);
  const [unread, setUnread] = useState<Set<string>>(() => new Set(initialData.notices.map((n) => n.id)));
  const [toasts, setToasts] = useState<{ id: number; text: string }[]>([]);
  const [refreshing, setRefreshing] = useState(false);

  const [theme, setTheme] = useState<CorbelTheme>(() => {
    try {
      const saved = window.localStorage.getItem("catcare_admin_theme");
      return saved === "dark" ? "dark" : "light";
    } catch {
      return "light";
    }
  });

  const [palette, setPalette] = useState<CorbelPalette>(() => {
    try {
      const saved = window.localStorage.getItem("catcare_admin_palette");
      return saved === "pastel" || saved === "mono" || saved === "ocean" || saved === "sage" || saved === "catcare"
        ? saved
        : "catcare";
    } catch {
      return "catcare";
    }
  });

  useEffect(() => {
    try {
      window.localStorage.setItem("catcare_admin_theme", theme);
    } catch {
      /* ignore */
    }
  }, [theme]);

  useEffect(() => {
    try {
      window.localStorage.setItem("catcare_admin_palette", palette);
    } catch {
      /* ignore */
    }
  }, [palette]);

  const toast = useCallback((text: string) => {
    const id = Date.now() + Math.random();
    setToasts((t) => [...t.slice(-2), { id, text }]);
    window.setTimeout(() => setToasts((t) => t.filter((x) => x.id !== id)), 3200);
  }, []);

  const go = useCallback(
    (v: View) => {
      setView(v);
      setBell(false);
      mainRef.current?.scrollTo({ top: 0 });
      if (v !== "settings" && data.urls.tabUrls?.[v]) {
        try {
          window.history.replaceState(null, "", data.urls.tabUrls[v]);
        } catch {
          /* ignore */
        }
      }
    },
    [data.urls.tabUrls],
  );

  const refreshData = useCallback(async () => {
    setRefreshing(true);
    try {
      const res = await fetch(data.urls.data, { headers: { Accept: "application/json" } });
      if (!res.ok) throw new Error("Gagal menyegarkan data.");
      const next = (await res.json()) as AdminBootstrapData;
      setData(next);
      toast("Data panel berhasil diperbarui");
    } catch {
      toast("Gagal menyegarkan data dari server");
    } finally {
      setRefreshing(false);
    }
  }, [data.urls.data, toast]);

  const handleOrderCreated = useCallback(
    (order: WorkspaceOrder, nextDashboard: AdminBootstrapData) => {
      setData(nextDashboard);
      setOpenOrderId(order.id);
      toast(`Transaksi ${order.invoiceCode} berhasil disimpan`);
    },
    [toast],
  );

  const handleProductsUpdated = useCallback(
    (nextDashboard: AdminBootstrapData, message: string) => {
      setData(nextDashboard);
      toast(message);
    },
    [toast],
  );

  const setThemeTo = (next: CorbelTheme, btn?: HTMLElement | null) => {
    if (next === theme) return;
    const flip = () => {
      if (rootRef.current) rootRef.current.dataset.theme = next;
      setTheme(next);
    };
    const doc = document as Document & { startViewTransition?: (cb: () => void) => { ready: Promise<void> } };
    if (!doc.startViewTransition || reduce || !btn) {
      flip();
      return;
    }
    const r = btn.getBoundingClientRect();
    const x = r.left + r.width / 2;
    const y = r.top + r.height / 2;
    const end = Math.hypot(Math.max(x, window.innerWidth - x), Math.max(y, window.innerHeight - y));
    doc
      .startViewTransition(flip)
      .ready.then(() => {
        document.documentElement.animate(
          { clipPath: [`circle(0px at ${x}px ${y}px)`, `circle(${end}px at ${x}px ${y}px)`] },
          { duration: 550, easing: "cubic-bezier(.65,0,.35,1)", pseudoElement: "::view-transition-new(root)" },
        );
      })
      .catch(() => {});
  };

  useEffect(() => {
    if (!bell) return;
    const onKey = (e: KeyboardEvent) => {
      if (e.key === "Escape") setBell(false);
    };
    const onDown = (e: PointerEvent) => {
      if (!(e.target as HTMLElement).closest("[data-cb-bell]")) setBell(false);
    };
    window.addEventListener("keydown", onKey);
    window.addEventListener("pointerdown", onDown);
    return () => {
      window.removeEventListener("keydown", onKey);
      window.removeEventListener("pointerdown", onDown);
    };
  }, [bell]);

  const handleLogout = async () => {
    try {
      await fetch(data.urls.logout, {
        method: "POST",
        headers: { "X-CSRF-TOKEN": getCsrfToken() },
      });
    } finally {
      window.location.href = data.urls.home;
    }
  };

  const pages: Record<View, { id: View; label: string; icon: LucideIcon }> = {
    dashboard: { id: "dashboard", label: "Ringkasan", icon: LayoutGrid },
    pos: { id: "pos", label: "Kasir POS", icon: ShoppingCart },
    products: { id: "products", label: data.user.canManageProducts ? "Produk" : "Stok Produk", icon: Package },
    orders: { id: "orders", label: "Transaksi", icon: Clock },
    schedules: { id: "schedules", label: "Jadwal", icon: Calendar },
    reservations: { id: "reservations", label: "Reservasi & QR", icon: CalendarCheck },
    payments: { id: "payments", label: "Pembayaran", icon: Wallet },
    references: { id: "references", label: "Rujukan AI", icon: Sparkles },
    reports: { id: "reports", label: "Laporan", icon: FileText },
    users: { id: "users", label: "Pengguna", icon: Users },
    settings: { id: "settings", label: "Pengaturan", icon: Settings },
  };

  const tabItems: PillItem<TabId>[] = visibleTabs.map((id) => ({
    id,
    label: pages[id].label,
    count:
      id === "orders"
        ? data.analytics.todayTransactionsCount
        : id === "products"
          ? data.analytics.lowStockCount
          : id === "schedules"
            ? data.analytics.activeSchedulesCount
            : id === "reservations"
              ? data.analytics.confirmedReservationsCount
              : id === "payments"
                ? data.analytics.pendingPaymentsCount
                : id === "references"
                  ? data.analytics.activeReferencesCount
                  : id === "users"
                    ? data.analytics.totalUsersCount
                    : undefined,
  }));

  const unreadN = unread.size;
  const openOrder = useMemo(() => data.orders.find((o) => o.id === openOrderId) ?? null, [data.orders, openOrderId]);

  return (
    <MotionConfig reducedMotion="user">
      <div ref={rootRef} data-theme={theme} data-palette={palette} className="cb relative isolate min-h-[100dvh] w-full min-w-0 overflow-x-clip lg:h-[100dvh] lg:overflow-hidden">
        <style>{STYLE}</style>
        <div className="cb-mesh pointer-events-none fixed inset-0 -z-10 overflow-hidden lg:absolute" aria-hidden="true">
          <i />
          <i />
          <i />
        </div>

        <div className="relative mx-auto flex w-full max-w-[100rem] flex-col lg:h-full">
          {/* Dock kiri (lg+) & dock bawah (mobile) */}
          <div className="fixed inset-x-0 bottom-[max(12px,env(safe-area-inset-bottom))] z-40 flex justify-center lg:absolute lg:inset-x-auto lg:bottom-0 lg:left-5 lg:top-0 lg:items-center">
            <motion.nav
              aria-label="Navigasi samping admin"
              data-cb-bell=""
              className="relative flex gap-0.5 rounded-full bg-[var(--cb-dock)] p-1.5 text-[var(--cb-on-dock)] shadow-[0_20px_40px_-18px_rgba(24,20,60,.5)] sm:gap-1 lg:flex-col lg:p-2 [.cb[data-theme=dark]_&]:shadow-[inset_0_0_0_1px_var(--cb-line),0_20px_40px_-18px_rgba(0,0,0,.6)]"
              initial={{ opacity: 0, scale: 0.9 }}
              animate={{ opacity: 1, scale: 1 }}
              transition={{ duration: 0.6, ease: EXPO }}
            >
              <button type="button" onClick={() => go("dashboard")} aria-current={view === "dashboard" ? "page" : undefined} aria-label="Ringkasan" className="cb-dock-btn cb-dock-mob lg:hidden">
                <LayoutGrid size={18} aria-hidden="true" />
              </button>
              {posEnabled && (
                <button type="button" onClick={() => go("pos")} aria-current={view === "pos" ? "page" : undefined} aria-label="Kasir POS" className="cb-dock-btn cb-dock-mob lg:hidden">
                  <ShoppingCart size={18} aria-hidden="true" />
                </button>
              )}
              <button type="button" onClick={() => go("products")} aria-current={view === "products" ? "page" : undefined} aria-label={pages.products.label} className="cb-dock-btn cb-dock-mob lg:hidden">
                <Package size={18} aria-hidden="true" />
              </button>
              {posEnabled && (
                <button type="button" onClick={() => go("orders")} aria-current={view === "orders" ? "page" : undefined} aria-label="Transaksi" className="cb-dock-btn cb-dock-mob lg:hidden">
                  <Clock size={18} aria-hidden="true" />
                </button>
              )}
              {canManageUsers && (
                <button type="button" onClick={() => go("schedules")} aria-current={view === "schedules" ? "page" : undefined} aria-label="Jadwal" className="cb-dock-btn cb-dock-mob lg:hidden">
                  <Calendar size={18} aria-hidden="true" />
                </button>
              )}
              {canManageUsers && (
                <button type="button" onClick={() => go("reservations")} aria-current={view === "reservations" ? "page" : undefined} aria-label="Reservasi & QR" className="cb-dock-btn cb-dock-mob lg:hidden">
                  <QrCode size={18} aria-hidden="true" />
                </button>
              )}
              {canManageUsers && (
                <button type="button" onClick={() => go("payments")} aria-current={view === "payments" ? "page" : undefined} aria-label="Pembayaran" className="cb-dock-btn cb-dock-mob lg:hidden">
                  <Wallet size={18} aria-hidden="true" />
                </button>
              )}
              {canManageUsers && (
                <button type="button" onClick={() => go("references")} aria-current={view === "references" ? "page" : undefined} aria-label="Rujukan AI" className="cb-dock-btn cb-dock-mob lg:hidden">
                  <Sparkles size={18} aria-hidden="true" />
                </button>
              )}
              {canManageUsers && (
                <button type="button" onClick={() => go("reports")} aria-current={view === "reports" ? "page" : undefined} aria-label="Laporan" className="cb-dock-btn cb-dock-mob lg:hidden">
                  <FileText size={18} aria-hidden="true" />
                </button>
              )}
              {canManageUsers && (
                <button type="button" onClick={() => go("users")} aria-current={view === "users" ? "page" : undefined} aria-label="Pengguna" className="cb-dock-btn cb-dock-mob lg:hidden">
                  <Users size={18} aria-hidden="true" />
                </button>
              )}

              <span className="mx-0.5 my-2.5 w-px bg-white/15 sm:mx-1 lg:hidden" aria-hidden="true" />

              <a href={data.urls.home} aria-label="Halaman Depan" className="cb-dock-btn cb-dock-lg max-lg:hidden">
                <Home size={18} aria-hidden="true" />
                <span className="cb-tipr">Halaman Depan</span>
              </a>

              {data.urls.dokterPanel && (
                <a href={data.urls.dokterPanel} aria-label="Panel Dokter" className="cb-dock-btn cb-dock-lg max-lg:hidden">
                  <Stethoscope size={18} aria-hidden="true" />
                  <span className="cb-tipr">Panel Dokter</span>
                </a>
              )}

              <a href={data.urls.chat} aria-label="Konsultasi AI" className="cb-dock-btn cb-dock-lg max-lg:hidden">
                <MessageSquare size={18} aria-hidden="true" />
                <span className="cb-tipr">Konsultasi AI</span>
              </a>

              <button type="button" onClick={() => go("settings")} aria-current={view === "settings" ? "page" : undefined} aria-label="Pengaturan" className="cb-dock-btn">
                <Settings size={18} aria-hidden="true" />
                <span className="cb-tipr">Pengaturan</span>
              </button>

              <span className="mx-0.5 my-2.5 w-px bg-white/15 sm:mx-1 lg:mx-2.5 lg:my-1 lg:h-px lg:w-auto" aria-hidden="true" />

              <button type="button" onClick={() => setBell((b) => !b)} aria-expanded={bell} aria-label="Notifikasi" className="cb-dock-btn">
                <Bell size={18} aria-hidden="true" />
                {unreadN > 0 && <span className="absolute right-[10px] top-[9px] h-2 w-2 rounded-full bg-[var(--cb-down)] shadow-[0_0_0_2px_var(--cb-dock)] max-sm:right-[8px] max-sm:top-[7px]" aria-hidden="true" />}
                <span className="cb-tipr">Notifikasi</span>
              </button>

              <button
                type="button"
                onClick={(e) => setThemeTo(theme === "dark" ? "light" : "dark", e.currentTarget)}
                aria-label={theme === "dark" ? "Tema terang" : "Tema gelap"}
                className="cb-dock-btn"
              >
                {theme === "dark" ? <Sun size={18} aria-hidden="true" /> : <Moon size={18} aria-hidden="true" />}
                <span className="cb-tipr">Tema</span>
              </button>

              <button type="button" onClick={handleLogout} aria-label="Keluar" className="cb-dock-btn">
                <LogOut size={18} aria-hidden="true" />
                <span className="cb-tipr">Keluar</span>
              </button>

              <AnimatePresence>
                {bell && (
                  <div className="absolute bottom-[calc(100%+10px)] left-1/2 w-[min(360px,calc(100vw-24px))] -translate-x-1/2 lg:bottom-auto lg:left-[calc(100%+14px)] lg:top-1/2 lg:translate-x-0 lg:-translate-y-1/2">
                    <motion.div
                      role="dialog"
                      aria-label="Notifikasi"
                      className="cb-float overflow-hidden rounded-[22px] text-[var(--cb-text)]"
                      initial={{ opacity: 0, scale: 0.95, y: 8 }}
                      animate={{ opacity: 1, scale: 1, y: 0 }}
                      exit={{ opacity: 0, scale: 0.97, y: 4, transition: { duration: 0.15 } }}
                      transition={{ duration: 0.35, ease: BACK }}
                    >
                      <div className="flex items-center justify-between border-b border-[var(--cb-line)] px-4 py-3.5">
                        <b className="text-sm font-bold">Notifikasi Gerai</b>
                        <button type="button" className="text-[12.5px] font-semibold text-[var(--cb-primary-ink)] hover:underline" onClick={() => setUnread(new Set())}>
                          Tandai dibaca
                        </button>
                      </div>
                      <ul className="m-0 list-none p-0">
                        {data.notices.length === 0 ? (
                          <li className="cb-faint px-4 py-6 text-center text-xs">Tidak ada notifikasi baru.</li>
                        ) : (
                          data.notices.map((n) => {
                            const on = unread.has(n.id);
                            const Icon = n.kind === "stock" ? TriangleAlert : ShoppingCart;
                            return (
                              <li key={n.id} className={`flex gap-[11px] border-b border-[var(--cb-line)] px-4 py-3 last:border-b-0 ${on ? "bg-[color-mix(in_srgb,var(--cb-primary-soft)_55%,transparent)]" : ""}`}>
                                <span className="cb-well grid h-8 w-8 flex-none place-items-center rounded-full text-[var(--cb-primary)]">
                                  <Icon size={16} aria-hidden="true" />
                                </span>
                                <span className="min-w-0">
                                  <p className="text-[13.5px]">{n.text}</p>
                                  <small className="cb-faint text-xs">
                                    {relTime(n.ago)}
                                    {on ? " · baru" : ""}
                                  </small>
                                </span>
                              </li>
                            );
                          })
                        )}
                      </ul>
                    </motion.div>
                  </div>
                )}
              </AnimatePresence>
            </motion.nav>
          </div>

          {/* Top Bar */}
          <motion.header
            className="grid grid-cols-[minmax(0,1fr)_auto] items-center gap-3.5 px-4 pb-3 pt-4 sm:px-6 lg:grid-cols-[auto_1fr_auto] lg:gap-5 lg:pb-5 lg:pl-[104px] lg:pr-7 lg:pt-[22px]"
            initial={{ opacity: 0, y: -10 }}
            animate={{ opacity: 1, y: 0 }}
            transition={{ duration: 0.6, ease: EXPO }}
          >
            <button type="button" onClick={() => go("dashboard")} className="inline-flex min-w-0 items-center gap-2.5 rounded-[14px] text-left">
              <span className="grid h-10 w-10 flex-none place-items-center rounded-[13px] bg-[var(--cb-primary)] text-white shadow-[0_8px_18px_-6px_color-mix(in_srgb,var(--cb-primary)_60%,transparent)] [.cb[data-palette=mono][data-theme=dark]_&]:text-[#111]">
                <Logo className="h-6 w-6" />
              </span>
              <span className="grid min-w-0 leading-[1.2]">
                <b className="truncate text-[17px] font-bold tracking-[-0.02em] max-md:text-[15px]">{data.storeName}</b>
                <small className="cb-muted whitespace-nowrap text-xs max-xl:hidden">Panel {data.user.roleLabel}</small>
              </span>
            </button>

            <div className="hidden min-w-0 justify-self-center lg:block">
              <PillTabs<TabId> variant="ink" label="Menu Admin" value={visibleTabs.includes(view as TabId) ? (view as TabId) : null} onSelect={(v) => go(v)} items={tabItems} />
            </div>

            <div className="flex items-center gap-2.5 justify-self-end">
              <a href={data.urls.chat} className="cb-btn cb-btn-sm cb-btn-sm-up max-sm:hidden">
                <MessageSquare size={14} aria-hidden="true" />
                Konsultasi AI
              </a>
              <span className="rounded-full bg-[var(--cb-primary-soft)] px-3 py-1 text-xs font-semibold text-[var(--cb-primary-ink)] max-sm:hidden">
                {data.user.roleLabel}
              </span>
              <button
                type="button"
                onClick={() => go("settings")}
                title={`${data.user.name} (${data.user.roleLabel})`}
                className="grid h-11 w-11 place-items-center rounded-full bg-[var(--cb-glass-2)] p-0.5 shadow-[inset_0_0_0_1px_var(--cb-rim)]"
              >
                <Avatar initials={initialsOf(data.user.name) || "CC"} hue={252} size={38} />
                <span className="sr-only">Pengaturan akun {data.user.name}</span>
              </button>
            </div>
          </motion.header>

          {/* Main Content */}
          <main ref={mainRef} className="cb-scroll min-w-0 flex-1 px-4 pb-[120px] sm:px-6 lg:overflow-y-auto lg:pb-10 lg:pl-[104px] lg:pr-7">
            <div className="mb-5 flex min-h-12 flex-wrap items-center gap-x-6 gap-y-3 max-md:mb-4">
              <RiseTitle key={view} text={pages[view].label} />
              <div className="ml-auto inline-flex h-[34px] items-center gap-[7px] rounded-full bg-[var(--cb-mint)] pl-3 pr-[13px] text-[13.5px] font-semibold text-[#232142] [.cb[data-palette=mono][data-theme=dark]_&]:bg-[var(--cb-glass-2)] [.cb[data-palette=mono][data-theme=dark]_&]:text-[var(--cb-text)] [.cb[data-palette=mono]:not([data-theme=dark])_&]:shadow-[inset_0_0_0_1px_var(--cb-line)]">
                <span className="cb-ping relative h-[7px] w-[7px] rounded-full bg-current" aria-hidden="true" />
                <Odometer value={posEnabled ? data.analytics.todayTransactionsCount : (data.analytics.activeUsersCount ?? data.analytics.totalProductsCount)} />
                <span className="font-medium max-md:hidden">{posEnabled ? "struk hari ini" : "pengguna aktif"}</span>
              </div>
            </div>

            <AnimatePresence mode="wait" initial={false}>
              <motion.div key={view} exit={{ opacity: 0, y: -8, transition: { duration: 0.18 } }}>
                {view === "dashboard" && (
                  <DashboardView
                    analytics={data.analytics}
                    posEnabled={posEnabled}
                    canManageProducts={data.user.canManageProducts}
                    canManageUsers={canManageUsers}
                    dokterPanelUrl={data.urls.dokterPanel}
                    onGo={go}
                    onOpenNewProduct={() => {
                      go("products");
                      setEditingProduct(null);
                      setProductModal("create");
                    }}
                    onOpenNewUser={() => {
                      go("users");
                      setEditingUser(null);
                      setUserModal("create");
                    }}
                    onRefresh={refreshData}
                    refreshing={refreshing}
                  />
                )}
                {posEnabled && view === "pos" && data.urls.checkout && (
                  <PosView
                    products={data.products}
                    categories={data.categories}
                    paymentMethods={data.paymentMethods}
                    cashierName={data.user.name}
                    checkoutUrl={data.urls.checkout}
                    preselectedProductId={preselectedProductId}
                    onClearPreselect={() => setPreselectedProductId(null)}
                    onOrderCreated={handleOrderCreated}
                    toast={toast}
                  />
                )}
                {view === "products" && (
                  <ProductsView
                    products={data.products}
                    stockMovements={data.stockMovements ?? []}
                    categories={data.categories}
                    canManageProducts={data.user.canManageProducts}
                    posEnabled={posEnabled}
                    onAddProduct={() => {
                      setEditingProduct(null);
                      setProductModal("create");
                    }}
                    onEditProduct={(p) => {
                      setEditingProduct(p);
                      setProductModal("edit");
                    }}
                    onAdjustStock={(p) => setAdjustingStockProduct(p)}
                    onDeleteProduct={(p) => setDeletingProduct(p)}
                    onPickForPos={(id) => {
                      setPreselectedProductId(id);
                      go("pos");
                    }}
                  />
                )}
                {posEnabled && view === "orders" && (
                  <OrdersView
                    orders={data.orders}
                    paymentMethods={data.paymentMethods}
                    analytics={data.analytics}
                    onOpen={setOpenOrderId}
                    onGoPos={() => go("pos")}
                  />
                )}
                {canManageUsers && view === "schedules" && (
                  <AdminSchedulesView
                    schedules={data.practiceSchedules ?? []}
                    doctors={data.doctors ?? []}
                    clinicRoomName={data.clinicRoomName ?? "Ruang Pemeriksaan Klinik"}
                    baseUrl={data.urls.practiceSchedulesBase ?? null}
                    onAddSlot={() => {
                      setEditingSchedule(null);
                      setScheduleModalOpen(true);
                    }}
                    onEditSlot={(s) => {
                      setEditingSchedule(s);
                      setScheduleModalOpen(true);
                    }}
                    onUpdated={handleProductsUpdated}
                    toast={toast}
                  />
                )}
                {canManageUsers && view === "reservations" && (
                  <AdminReservationsView
                    reservations={data.reservations ?? []}
                    baseUrl={data.urls.reservationsBase ?? null}
                    scanQrUrl={data.urls.reservationsScanQr ?? null}
                    onUpdated={handleProductsUpdated}
                    toast={toast}
                  />
                )}
                {canManageUsers && view === "payments" && (
                  <AdminPaymentsView
                    payments={data.payments ?? []}
                    onOpenVerify={(p) => setVerifyingPayment(p)}
                  />
                )}
                {canManageUsers && view === "references" && (
                  <AdminReferencesView
                    references={data.chatbotReferences ?? []}
                    baseUrl={data.urls.chatbotReferencesBase ?? null}
                    onAddReference={() => {
                      setEditingReference(null);
                      setReferenceModalOpen(true);
                    }}
                    onEditReference={(r) => {
                      setEditingReference(r);
                      setReferenceModalOpen(true);
                    }}
                    onUpdated={handleProductsUpdated}
                    toast={toast}
                  />
                )}
                {canManageUsers && view === "reports" && data.reportSummary && (
                  <AdminReportsView
                    summary={data.reportSummary}
                    reservations={data.reservations ?? []}
                    payments={data.payments ?? []}
                    stockMovements={data.stockMovements ?? []}
                    notificationLogs={data.notificationLogs ?? []}
                    exportBaseUrl={data.urls.reportsExportBase ?? null}
                  />
                )}
                {canManageUsers && view === "users" && (
                  <UsersView
                    users={data.managedUsers ?? []}
                    allowedRoles={data.allowedRoles ?? []}
                    currentUserId={data.user.id}
                    usersBaseUrl={data.urls.usersBase ?? null}
                    onAddUser={() => {
                      setEditingUser(null);
                      setUserModal("create");
                    }}
                    onEditUser={(u) => {
                      setEditingUser(u);
                      setUserModal("edit");
                    }}
                    onUsersUpdated={handleProductsUpdated}
                    toast={toast}
                  />
                )}
                {view === "settings" && (
                  <SettingsView
                    theme={theme}
                    palette={palette}
                    onTheme={setThemeTo}
                    onPalette={setPalette}
                    user={data.user}
                    storeName={data.storeName}
                    profileUrl={data.urls.profile}
                    onUserUpdated={(u) => setData((d) => ({ ...d, user: u }))}
                    toast={toast}
                  />
                )}
              </motion.div>
            </AnimatePresence>
          </main>
        </div>

        <OrderSheet order={openOrder} onClose={() => setOpenOrderId(null)} />

        {data.user.canManageProducts && (
          <>
            <ProductFormSheet
              open={productModal !== null}
              mode={productModal ?? "create"}
              product={editingProduct}
              categories={data.categories}
              storeUrl={data.urls.productsStore}
              baseUrl={data.urls.productsBase}
              onClose={() => {
                setProductModal(null);
                setEditingProduct(null);
              }}
              onSaved={handleProductsUpdated}
              toast={toast}
            />
            <StockAdjustSheet
              product={adjustingStockProduct}
              baseUrl={data.urls.productsBase}
              onClose={() => setAdjustingStockProduct(null)}
              onSaved={handleProductsUpdated}
              toast={toast}
            />
            <DeleteProductSheet
              product={deletingProduct}
              baseUrl={data.urls.productsBase}
              onClose={() => setDeletingProduct(null)}
              onDeleted={handleProductsUpdated}
              toast={toast}
            />
          </>
        )}

        {canManageUsers && (
          <>
            <AdminScheduleFormSheet
              open={scheduleModalOpen}
              slot={editingSchedule}
              doctors={data.doctors ?? []}
              clinicRoomName={data.clinicRoomName ?? "Ruang Pemeriksaan Klinik"}
              storeUrl={data.urls.practiceSchedulesStore ?? null}
              baseUrl={data.urls.practiceSchedulesBase ?? null}
              onClose={() => {
                setScheduleModalOpen(false);
                setEditingSchedule(null);
              }}
              onSaved={handleProductsUpdated}
              toast={toast}
            />
            <AdminPaymentVerifySheet
              payment={verifyingPayment}
              baseUrl={data.urls.paymentsBase ?? null}
              onClose={() => setVerifyingPayment(null)}
              onSaved={handleProductsUpdated}
              toast={toast}
            />
            <AdminReferenceFormSheet
              open={referenceModalOpen}
              reference={editingReference}
              categories={data.chatbotReferenceCategories ?? []}
              storeUrl={data.urls.chatbotReferencesStore ?? null}
              baseUrl={data.urls.chatbotReferencesBase ?? null}
              onClose={() => {
                setReferenceModalOpen(false);
                setEditingReference(null);
              }}
              onSaved={handleProductsUpdated}
              toast={toast}
            />
            <UserFormSheet
              open={userModal !== null}
              mode={userModal ?? "create"}
              managedUser={editingUser}
              allowedRoles={data.allowedRoles ?? []}
              currentUserId={data.user.id}
              storeUrl={data.urls.usersStore ?? null}
              baseUrl={data.urls.usersBase ?? null}
              onClose={() => {
                setUserModal(null);
                setEditingUser(null);
              }}
              onSaved={handleProductsUpdated}
              toast={toast}
            />
          </>
        )}

        {/* Toasts */}
        <div className="pointer-events-none fixed inset-x-3 bottom-[92px] z-[90] grid justify-items-center gap-2 lg:bottom-[18px]" role="status" aria-live="polite">
          <AnimatePresence>
            {toasts.map((t) => (
              <motion.div
                key={t.id}
                layout
                className="pointer-events-auto flex max-w-[min(420px,calc(100vw-36px))] items-center gap-2.5 rounded-full bg-[var(--cb-pill)] py-2.5 pl-2.5 pr-4 text-[13.5px] font-semibold text-[var(--cb-on-pill)] shadow-[var(--cb-shadow-pop)]"
                initial={{ opacity: 0, y: 16, scale: 0.96 }}
                animate={{ opacity: 1, y: 0, scale: 1 }}
                exit={{ opacity: 0, y: 8, scale: 0.98, transition: { duration: 0.2 } }}
                transition={{ duration: 0.4, ease: BACK }}
              >
                <span className="grid h-[26px] w-[26px] flex-none place-items-center rounded-full bg-[var(--cb-mint)] text-[#232142] shadow-[inset_0_0_0_1px_rgba(0,0,0,.08)]">
                  <Check size={14} strokeWidth={2.4} aria-hidden="true" />
                </span>
                {t.text}
              </motion.div>
            ))}
          </AnimatePresence>
        </div>
      </div>
    </MotionConfig>
  );
}
