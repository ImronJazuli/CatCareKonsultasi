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
  Check,
  ClipboardList,
  Clock,
  FileText,
  Home,
  Info,
  LayoutDashboard,
  LayoutGrid,
  LogOut,
  MessageSquare,
  Moon,
  Package,
  Pencil,
  Plus,
  RefreshCw,
  Search,
  Settings,
  Sparkles,
  Stethoscope,
  Sun,
  Trash2,
  TriangleAlert,
  UserCheck,
  X,
  type LucideIcon,
} from "lucide-react";

export type CorbelPalette = "catcare" | "pastel" | "mono" | "ocean" | "sage";
export type CorbelTheme = "light" | "dark";
export type UserRole = "admin" | "dokter";
export type TabId = "dashboard" | "queue" | "screenings" | "doctors" | "records";
export type View = TabId | "settings";

export interface DoctorPetOption {
  id: number;
  name: string;
  species: string;
  breed: string | null;
  ageLabel: string;
  weightKg: number | null;
  ownerName: string;
  allergies: string | null;
}

export interface DoctorReservationItem {
  id: number;
  reservationCode: string;
  customerName: string;
  petId: number;
  petName: string;
  petSpecies: string;
  petAvatarUrl?: string;
  scheduledAtLabel: string;
  complaintSummary: string | null;
  status: string;
  statusLabel: string;
}

export interface PrescriptionEntry {
  id: number;
  medicineName: string;
  dosage: string;
  frequency: string | null;
  duration: string | null;
  instructions: string | null;
}

export interface MedicalRecordEntry {
  id: number;
  recordCode: string;
  consultationId: number | null;
  reservationId: number | null;
  reservationCode: string | null;
  petId: number;
  petName: string;
  petSpecies: string;
  petAvatarUrl?: string;
  ownerName: string;
  doctorId: number;
  doctorName: string;
  examinationNotes: string;
  diagnosis: string;
  treatmentAction: string;
  weightKg: number | null;
  temperatureC: number | null;
  recordedAtLabel: string;
  prescriptions: PrescriptionEntry[];
}

export interface DoctorProfileInfo {
  title: string;
  sipNumber: string;
  specialization: string;
  practiceDays: string;
  practiceHours: string;
  roomName: string;
  isAvailable: boolean;
  bio: string;
}

export interface DoctorDirectoryEntry {
  id: number;
  name: string;
  email: string;
  title: string;
  sipNumber: string;
  specialization: string;
  practiceDays: string;
  practiceHours: string;
  roomName: string;
  isAvailable: boolean;
  bio: string;
  hue: number;
}

export interface PracticeScheduleSlot {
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

export interface DoctorProductOption {
  id: number;
  name: string;
  category: string;
  price: number;
  stock: number;
}

export interface ConsultationMessageEntry {
  id: number;
  consultationId: number;
  senderId: number | null;
  senderRole: "customer" | "dokter" | string;
  senderName: string;
  message: string;
  readAt: string | null;
  timeLabel: string;
}

export interface DoctorConsultationItem {
  id: number;
  queueCode: string;
  customerId: number | null;
  petId?: number | null;
  doctorId: number | null;
  customerName: string;
  doctorName: string;
  petName: string;
  petType: string;
  petAvatarUrl?: string;
  petAge: string | null;
  urgency: "DARURAT" | "SEGERA" | "PANTAU" | string;
  status: "menunggu" | "ditangani" | "dijadwalkan" | "selesai" | string;
  visitType: string;
  scheduledAt: string | null;
  scheduledAtLabel: string | null;
  complaint: string;
  doctorNotes: string | null;
  actionPlan: string | null;
  recommendedProductId: number | null;
  recommendedProductName: string | null;
  recommendedProductPrice: number | null;
  recommendedDosage: string | null;
  handledAtLabel: string | null;
  statusUpdatedAtLabel?: string | null;
  messages?: ConsultationMessageEntry[];
  createdAtLabel: string;
  placedMinutes: number;
  hue: number;
}

export interface ScreeningMessage {
  id: number;
  role: "user" | "model" | string;
  content: string;
  urgency: string | null;
  timeLabel: string;
}

export interface AiScreeningThread {
  customerId: number;
  customerName: string;
  customerEmail: string;
  latestUrgency: string;
  latestComplaint: string;
  latestComplaintSnippet: string;
  latestReplySnippet: string;
  messagesCount: number;
  updatedAtLabel: string;
  updatedMinutes: number;
  hue: number;
  messages: ScreeningMessage[];
}

export interface DoctorNotice {
  id: string;
  kind: "urgent" | "queue" | "screening";
  text: string;
  ago: number;
}

export interface DoctorAnalytics {
  currentYear: number;
  currentMonthIndex: number;
  waitingCount: number;
  handlingCount: number;
  scheduledCount: number;
  completedCount: number;
  totalConsultationsCount: number;
  triageScore: number;
  emergencyCount: number;
  soonCount: number;
  monitorCount: number;
  todayConsultationsCount: number;
  yesterdayConsultationsCount: number;
  monthConsultationsCount: number;
  prevMonthConsultationsCount: number;
  screeningsCount: number;
  highPriorityScreeningsCount: number;
  availableDoctorsCount: number;
  monthlyConsultations: { cur: number[]; prev: number[] };
  heatmap: number[][];
  urgencyBreakdown: { label: string; value: number }[];
  dailyTrend: number[];
}

export interface DoctorBootstrapData {
  storeName: string;
  migrationReady: boolean;
  initialTab?: View;
  user: {
    id: number;
    name: string;
    email: string;
    role: UserRole;
    roleLabel: string;
    canEditAllSchedules: boolean;
    canRecordMedicalNotes: boolean;
    profile: DoctorProfileInfo;
  };
  urls: {
    data: string;
    consultationsStore: string | null;
    consultationsBase: string | null;
    medicalRecordsStore: string | null;
    profile: string;
    schedulesBase: string;
    practiceSchedulesStore: string;
    practiceSchedulesBase: string;
    logout: string;
    chat: string;
    home: string;
    adminPanel: string | null;
    tabUrls: Record<TabId, string>;
  };
  petTypes: string[];
  urgencies: string[];
  statuses: string[];
  visitTypes: string[];
  clinicRoomName?: string;
  daysMap?: Record<number, string>;
  products: DoctorProductOption[];
  doctors: DoctorDirectoryEntry[];
  practiceSchedules?: PracticeScheduleSlot[];
  pets?: DoctorPetOption[];
  reservations?: DoctorReservationItem[];
  medicalRecords?: MedicalRecordEntry[];
  consultations: DoctorConsultationItem[];
  screenings: AiScreeningThread[];
  notices: DoctorNotice[];
  analytics: DoctorAnalytics;
}

const EXPO: [number, number, number, number] = [0.16, 1, 0.3, 1];
const IN_OUT: [number, number, number, number] = [0.65, 0, 0.35, 1];
const BACK: [number, number, number, number] = [0.22, 1, 0.36, 1];
const CALM: [number, number, number, number] = [0.22, 1, 0.36, 1];

const money = (n: number) => `Rp ${Math.round(n).toLocaleString("id-ID")}`;
const num = (n: number) => Math.round(n).toLocaleString("id-ID");
const initialsOf = (name: string) =>
  name
    .replace(/drh\.?|M\.Vet\.?|&/gi, "")
    .split(/\s+/)
    .filter(Boolean)
    .slice(0, 2)
    .map((w) => w.charAt(0).toUpperCase())
    .join("") || "DR";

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
const fillY = (v: number, max: number) => (1 - Math.min(1, max > 0 ? v / max : 0)) * 100;

const STATUS_META: Record<string, { label: string; bg: string; fg: string }> = {
  menunggu: { label: "Menunggu", bg: "var(--cb-warn-soft)", fg: "var(--cb-warn)" },
  ditangani: { label: "Ditangani", bg: "var(--cb-primary-soft)", fg: "var(--cb-primary-ink)" },
  dijadwalkan: { label: "Dijadwalkan", bg: "var(--cb-sea-soft)", fg: "var(--cb-sea)" },
  selesai: { label: "Selesai", bg: "var(--cb-up-soft)", fg: "var(--cb-up)" },
};

const URGENCY_META: Record<string, { label: string; bg: string; fg: string }> = {
  DARURAT: { label: "DARURAT", bg: "var(--cb-down-soft)", fg: "var(--cb-down)" },
  SEGERA: { label: "SEGERA", bg: "var(--cb-warn-soft)", fg: "var(--cb-warn)" },
  PANTAU: { label: "PANTAU", bg: "var(--cb-up-soft)", fg: "var(--cb-up)" },
  UMUM: { label: "Skrining Umum", bg: "var(--cb-well)", fg: "var(--cb-muted)" },
};

/* =========================================================================
   Styles: BCR Petcare Purple + Corbel Palettes (Unlayered for Tailwind v3 safety)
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
  --cb-c1:#d9534f;--cb-c2:#d19724;--cb-c3:#22997a;--cb-c4:#6e56cf;--cb-c5:#2a6f9a;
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
  --cb-c1:#f2937c;--cb-c2:#e8bd62;--cb-c3:#6fd3b0;--cb-c4:#a994ff;--cb-c5:#79b6e3;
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
  --cb-c1:#121212;--cb-c2:#6a6a66;--cb-c3:#a6a6a1;--cb-c4:#4f4f4c;--cb-c5:#c8c8c3;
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
  --cb-c1:#ededeb;--cb-c2:#a9a9a5;--cb-c3:#6c6c68;--cb-c4:#8e8e8a;--cb-c5:#c4c4bf;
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
  --cb-heat-0:#e3ebef;--cb-heat-1:#cbe1f0;--cb-heat-2:#98c5e5;--cb-heat-3:#5a9bc8;--cb-heat-4:#2a6f9a;
  --cb-sea:#1b6e78;--cb-sea-soft:#d3ecee;
}
.cb[data-palette="ocean"][data-theme="dark"]{
  --cb-bg:#0a1118;--cb-mesh-a:rgba(60,130,200,.34);--cb-mesh-b:rgba(40,160,170,.24);--cb-mesh-c:rgba(90,140,210,.16);
  --cb-glass-3:#1d272e;--cb-float:#1a242b;--cb-surface:#172129;
  --cb-text:#e8eef1;--cb-muted:#a7b3bb;--cb-faint:#8d9aa3;
  --cb-primary:#79b6e3;--cb-primary-2:#a9d2f1;--cb-primary-ink:#a9d2f1;--cb-primary-soft:rgba(121,182,227,.15);
  --cb-pill:#e8eef1;--cb-on-pill:#0f171c;--cb-dock:rgba(255,255,255,.08);--cb-on-dock:#e8eef1;--cb-ocean:#1e4c70;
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

function Avatar({ initials, hue, size = 36 }: { initials: string; hue: number; size?: number }) {
  return (
    <span
      className="cb-av"
      style={{ ["--h" as string]: String(hue), width: size, height: size, fontSize: size <= 28 ? 11 : 12 } as CSSProperties}
      aria-hidden="true"
    >
      {initials}
    </span>
  );
}

function Count({ value, format, duration = 1.0, delay = 0 }: { value: number; format: (n: number) => string; duration?: number; delay?: number }) {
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
  return <motion.span>{text}</motion.span>;
}

function Delta({ v }: { v: number }) {
  const down = v < 0;
  return (
    <span className={`cb-delta ${down ? "is-down" : ""}`}>
      <ArrowUp size={12} strokeWidth={2.4} aria-hidden="true" />
      <span className="sr-only">{down ? "turun " : "naik "}</span>
      {`${Math.abs(v * 100).toFixed(1)}%`}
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

function BadgePill({ label, bg, fg }: { label: string; bg: string; fg: string }) {
  return (
    <span className="inline-flex items-center gap-1 rounded-full px-2.5 py-0.5 text-[11px] font-bold whitespace-nowrap" style={{ background: bg, color: fg }}>
      {label}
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
    <div role={tabs ? "tablist" : "group"} aria-label={label} onKeyDown={onKey} className="cb-well relative inline-grid auto-cols-fr grid-flow-col rounded-full p-[3px]">
      <span className="pointer-events-none absolute inset-y-[3px] left-[3px]" style={{ width: `calc((100% - 6px) / ${items.length})` }} aria-hidden="true">
        <motion.span className="block h-full rounded-full bg-[var(--cb-glass-3)] shadow-[0_2px_8px_rgba(20,40,56,.1)] [.cb[data-theme=dark]_&]:bg-white/15" initial={false} animate={{ x: `${i * 100}%` }} transition={{ duration: 0.5, ease: EXPO }} />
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
            {n !== undefined && <span className={`min-w-5 rounded-full px-1.5 text-center text-[11px] font-semibold leading-[18px] transition-colors ${on ? "bg-[var(--cb-primary-soft)] text-[var(--cb-primary-ink)]" : "cb-well cb-faint"}`}>{n}</span>}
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
  attrs?: ButtonHTMLAttributes<HTMLButtonElement>;
}

function PillTabs<T extends string>({ items, value, onSelect, label }: { items: PillItem<T>[]; value: T | null; onSelect: (v: T) => void; label: string }) {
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
      animate(l, L0, { duration: right ? 0.55 : 0.36, ease: right ? IN_OUT : BACK });
      animate(r, R0, { duration: right ? 0.36 : 0.55, ease: right ? BACK : IN_OUT });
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

  const row = (copy: boolean) =>
    items.map((it) => {
      const on = it.id === value;
      const inner = (
        <>
          {it.label}
          {it.count !== undefined && it.count > 0 ? (
            <span className={`min-w-5 rounded-full px-1.5 text-center text-[11px] font-bold leading-4 ${copy ? "bg-white/20 [.cb[data-theme=dark]_&]:bg-black/15" : "cb-well"}`}>{it.count}</span>
          ) : null}
        </>
      );
      const cls = "inline-flex items-center gap-1.5 whitespace-nowrap rounded-full px-4 py-2.5 text-[13.5px] font-semibold";
      return copy ? (
        <span key={it.id} className={cls}>{inner}</span>
      ) : (
        <button key={it.id} type="button" data-tab={it.id} aria-current={on ? "page" : undefined} {...it.attrs} onClick={() => onSelect(it.id)} className={`${cls} relative z-[1] transition-colors ${on ? "" : "hover:bg-[var(--cb-well)]"}`}>
          {inner}
        </button>
      );
    });

  return (
    <nav aria-label={label} className="cb-noscroll min-w-0 max-w-full overflow-x-auto rounded-full bg-[var(--cb-glass)] shadow-[inset_0_0_0_1px_var(--cb-rim)]">
      <div ref={track} className="relative flex w-max gap-0.5 p-1">
        {row(false)}
        <motion.span aria-hidden="true" className="pointer-events-none absolute inset-0 z-[2] flex gap-0.5 bg-[var(--cb-pill)] p-1 text-[var(--cb-on-pill)]" style={{ clipPath: clip, opacity: op }}>
          {row(true)}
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
            {[...w].map((c, ci) => (
              <motion.span key={ci} className="inline-block" initial={{ y: "110%" }} animate={{ y: 0 }} transition={{ duration: 0.8, ease: EXPO, delay: n++ * 0.02 }}>
                {c}
              </motion.span>
            ))}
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
                <span key={d} className="h-[1.3em]">{d}</span>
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

function Land({ i = 0, className = "", children, label }: { i?: number; className?: string; children: ReactNode; label?: string }) {
  return (
    <motion.section aria-label={label} className={className} initial={{ opacity: 0, y: 26, scale: 0.985 }} animate={{ opacity: 1, y: 0, scale: 1 }} transition={{ duration: 0.9, ease: EXPO, delay: 0.05 + i * 0.07 }}>
      {children}
    </motion.section>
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
   Analytics Widgets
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
  more: string;
  onMore: () => void;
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
      <button type="button" onClick={onMore} className="cb-muted inline-flex w-full items-center gap-1.5 border-t border-dashed border-[var(--cb-line-2)] pt-2.5 text-left text-[12.5px] font-semibold underline decoration-[var(--cb-line-2)] underline-offset-[3px] hover:decoration-current max-sm:text-xs">
        {more}
      </button>
    </motion.article>
  );
}

function MiniBars({ values, delay }: { values: number[]; delay: number }) {
  const max = Math.max(1, ...values);
  return (
    <span className="flex h-[42px] items-stretch gap-[5px]">
      {values.map((v, i) => (
        <span key={i} className="cb-well relative w-[13px] overflow-hidden rounded-[5px]">
          <motion.span className="absolute inset-0 rounded-[5px]" style={{ background: i === values.length - 1 ? "var(--cb-primary)" : "var(--cb-c2)" }} initial={{ y: "100%" }} animate={{ y: `${fillY(v, max)}%` }} transition={{ duration: 1, ease: EXPO, delay: delay + i * 0.08 }} />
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
          <stop offset="0" style={{ stopColor: "var(--cb-c4)", stopOpacity: 0.28 }} />
          <stop offset="1" style={{ stopColor: "var(--cb-c4)", stopOpacity: 0 }} />
        </linearGradient>
      </defs>
      <motion.path d={`${line} L80 40 L4 40 Z`} fill={`url(#${id}g)`} initial={{ opacity: 0 }} animate={{ opacity: 1 }} transition={{ duration: 0.8, delay: delay + 0.4 }} />
      <motion.path d={line} fill="none" stroke="var(--cb-c4)" strokeWidth={2.2} strokeLinecap="round" strokeLinejoin="round" initial={{ pathLength: 0 }} animate={{ pathLength: 1 }} transition={{ duration: 1.2, ease: IN_OUT, delay }} />
      <motion.circle cx={end[0]} cy={end[1]} r={3.2} fill="var(--cb-surface)" stroke="var(--cb-c4)" strokeWidth={2.2} initial={{ scale: 0 }} animate={{ scale: 1 }} transition={{ duration: 0.5, ease: BACK, delay: delay + 1.0 }} />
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
          <motion.span className="absolute inset-0 rounded-[3px]" style={{ background: i === values.length - 1 ? "var(--cb-primary)" : "var(--cb-c2)" }} initial={{ y: "100%" }} animate={{ y: `${fillY(v, max)}%` }} transition={{ duration: 0.9, ease: EXPO, delay: delay + i * 0.04 }} />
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

function Gauge({ score, subLabel }: { score: number; subLabel: string }) {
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
      <svg viewBox="0 0 240 136" className="block h-auto w-full overflow-visible" role="img" aria-label={`Skor respons triase klinik ${score} dari 100`}>
        <defs>
          <linearGradient id={`${id}g`} x1="0" x2="1" y1="0" y2="0">
            <stop offset="0" style={{ stopColor: "var(--cb-c2)" }} />
            <stop offset=".55" style={{ stopColor: "var(--cb-c4)" }} />
            <stop offset="1" style={{ stopColor: "var(--cb-c3)" }} />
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
        <small className="cb-faint text-xs">{subLabel}</small>
      </div>
    </div>
  );
}

function ConsultationChart({
  currentYear,
  currentMonthIndex,
  monthlyConsultations,
}: {
  currentYear: number;
  currentMonthIndex: number;
  monthlyConsultations: { cur: number[]; prev: number[] };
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

  const cur = monthlyConsultations.cur;
  const prev = monthlyConsultations.prev;
  const data = year === "cur" ? cur : prev;
  const rawMax = Math.max(8, ...cur, ...prev) * 1.15;
  const step = Math.ceil(rawMax / 4);
  const max = Math.max(8, step * 4);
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
          Kunjungan &amp; Konsultasi Bulanan <InfoDot text="Jumlah kasus pasien yang masuk ke antrian dokter tiap bulan." />
        </h2>
        <span className="cb-faint text-[12.5px] max-sm:order-3 max-sm:w-full">
          {num(total)} kasus {year === "cur" ? "tahun berjalan" : `di ${currentYear - 1}`}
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
              <div key={i} className="relative h-0 pl-10">
                <motion.i className="block origin-left border-t border-dashed border-[var(--cb-line-2)]" initial={{ scaleX: 0 }} animate={{ scaleX: 1 }} transition={{ duration: 1.1, ease: EXPO, delay: 0.4 + i * 0.06 }} />
                <span className="cb-faint absolute left-0 -top-2 w-8 text-right text-[11px]">{Math.round(max * (1 - i / 4))}</span>
              </div>
            ))}
          </div>

          <motion.div
            className="pointer-events-none absolute left-10 right-0 top-0 z-[2] h-0 border-t-[1.5px] border-dashed border-[var(--cb-c4)]"
            initial={{ opacity: 0, y: H }}
            animate={{ opacity: 1, y: H * (1 - Math.min(1, avg / max)) }}
            transition={{ duration: 1, ease: EXPO, delay: entered ? 0.15 : 0.9 }}
            aria-hidden="true"
          >
            <span className="absolute -top-[21px] right-0 rounded-md bg-[var(--cb-sea-soft)] px-[7px] py-px text-[11px] font-semibold text-[var(--cb-sea)]">
              rata-rata {avg.toFixed(1)} kasus/bln
            </span>
          </motion.div>

          <div
            ref={colsRef}
            role="group"
            aria-label={`Konsultasi bulanan, ${yr}.`}
            className="absolute inset-y-0 left-10 right-0 grid grid-cols-12"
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
            <motion.div className="pointer-events-none absolute inset-y-0 left-0 z-[1] flex justify-center" style={{ width: "calc(100% / 12)" }} initial={{ x: "0%", opacity: 0 }} animate={{ x: `${shown * 100}%`, opacity: 1 }} transition={{ x: glide, opacity: { duration: 0.3, delay: entered ? 0 : 1.0 } }} aria-hidden="true">
              <span className="relative h-full w-[min(30px,66%)] overflow-hidden rounded-full">
                <motion.span className="cb-lens absolute inset-0 rounded-full" initial={{ y: "100%" }} animate={{ y: `${fillY(v, max)}%` }} transition={entered ? { duration: 0.6, ease: EXPO } : { duration: 0.8, ease: EXPO, delay: 1.0 }}>
                  <motion.span key={capKey} className="absolute left-1/2 top-[7px] -ml-[5px] h-2.5 w-2.5 rounded-full bg-white shadow-[0_0_0_4px_rgba(255,255,255,.3)]" initial={{ scale: capKey ? 1.8 : 1 }} animate={{ scale: 1 }} transition={{ duration: 0.6, ease: BACK }} />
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
                aria-label={`${m} ${yr}: ${num(data[i] ?? 0)} pasien`}
                onFocus={() => setShown(i)}
                onBlur={() => setShown(pinned)}
                onKeyDown={onKey(i)}
                className="group relative flex h-full justify-center rounded-[10px] focus-visible:outline-offset-[-2px]"
              >
                <span className="relative h-full w-[min(30px,66%)] overflow-hidden rounded-full">
                  <motion.span className="cb-hatch absolute inset-0 rounded-full" initial={{ y: "100%" }} animate={{ y: `${fillY(data[i] ?? 0, max)}%` }} transition={{ duration: entered ? 0.7 : 1.0, ease: EXPO, delay: (entered ? 0.05 : 0.4) + i * 0.03 }} />
                </span>
                <motion.span className={`absolute -bottom-[25px] text-[11px] transition-colors ${i === shown ? "font-semibold" : "cb-faint"}`} initial={{ opacity: 0, y: 6 }} animate={{ opacity: 1, y: 0 }} transition={{ duration: 0.5, delay: 0.4 + i * 0.03 }}>
                  {m}
                </motion.span>
              </button>
            ))}

            <motion.div className="pointer-events-none absolute left-0 top-0 z-[3]" style={{ width: "calc(100% / 12)" }} initial={{ x: "0%", y: tipY, opacity: 0, scale: 0.9 }} animate={{ x: `${shown * 100}%`, y: tipY, opacity: 1, scale: 1 }} transition={{ x: glide, y: glide, opacity: { duration: 0.4, delay: entered ? 0 : 1.2 }, scale: { duration: 0.5, ease: BACK, delay: entered ? 0 : 1.2 } }} aria-hidden="true">
              <motion.div className="cb-tip absolute left-1/2 top-0 min-w-[162px] rounded-xl px-3 py-2.5 text-xs" initial={false} animate={{ x: `-${10 + (shown / 11) * 80}%` }} transition={glide}>
                <p className="mb-[7px] font-semibold">
                  {MONTHS[shown]} {yr}
                </p>
                <dl className="m-0 grid gap-1">
                  <div className="flex justify-between gap-4">
                    <dt className="opacity-70">Pasien</dt>
                    <dd className="m-0 font-semibold">{num(v)} kasus</dd>
                  </div>
                  <div className="flex justify-between gap-4">
                    <dt className="opacity-70">vs thn lalu</dt>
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
          Jam Sibuk Poli Klinik <InfoDot text="Distribusi kedatangan & permintaan konsultasi dokter 4 minggu terakhir." />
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
          <span key={d} className="cb-faint text-center text-[11px]">{d}</span>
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
          <motion.div className="cb-tip pointer-events-none absolute left-0 top-0 z-[3] grid gap-px whitespace-nowrap rounded-[10px] px-[11px] py-[7px] text-xs" initial={{ opacity: 0, scale: 0.94, x: hot.x, y: hot.y - 52 }} animate={{ opacity: 1, scale: 1, x: hot.x, y: hot.y - 52 }} exit={{ opacity: 0, scale: 0.94 }} transition={{ duration: 0.2 }} style={{ translateX: "-50%" }} aria-hidden="true">
            <b className="font-semibold">{num(matrix[hot.r]?.[hot.c] ?? 0)} kasus</b>
            <span className="opacity-70">{DAYS[hot.c]}, {DAYPARTS[hot.r]}</span>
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
          Distribusi Urgensi Pasien <InfoDot text="Proporsi kasus berdasarkan tingkat prioritas klinis (DARURAT, SEGERA, PANTAU)." />
        </h2>
      </header>
      <div className="grid grid-cols-[minmax(0,1fr)_168px] items-center gap-[18px] max-sm:grid-cols-1">
        <div className="min-w-0">
          <p className="text-[26px] font-semibold leading-[1.1] tracking-[-0.025em]">
            <Count value={total} format={num} duration={1.1} delay={0.3} />
          </p>
          <p className="cb-faint mt-1.5 text-[12.5px]">total kasus terekam</p>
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
          <svg viewBox="0 0 160 160" className="block h-full w-full overflow-visible" role="img" aria-label="Distribusi tingkat urgensi">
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
            <small className="cb-faint text-xs">{total > 0 ? activePart?.label : "Kosong"}</small>
          </div>
        </div>
      </div>
    </>
  );
}

/* =========================================================================
   Views: Dashboard, Queue, AI Screenings, Doctors & Schedule, Settings
   ========================================================================= */
function DashboardView({
  analytics,
  canRecordMedicalNotes,
  onGo,
  onNewCase,
  onRefresh,
  refreshing,
}: {
  analytics: DoctorAnalytics;
  canRecordMedicalNotes: boolean;
  onGo: (v: View) => void;
  onNewCase: () => void;
  onRefresh: () => void;
  refreshing: boolean;
}) {
  const handled = analytics.handlingCount + analytics.scheduledCount + analytics.completedCount;
  const monthDelta = calcDelta(analytics.monthConsultationsCount, analytics.prevMonthConsultationsCount);
  const todayDelta = calcDelta(analytics.todayConsultationsCount, analytics.yesterdayConsultationsCount);

  return (
    <div className="flex flex-col gap-4">
      <motion.div className="flex flex-wrap items-center justify-between gap-2.5" initial={{ opacity: 0, y: 8 }} animate={{ opacity: 1, y: 0 }} transition={{ duration: 0.5 }}>
        <p className="cb-faint flex items-center gap-1.5 text-[12.5px]">
          <Stethoscope size={15} aria-hidden="true" />
          Triase Poli · Kasus Darurat: <b style={{ color: analytics.emergencyCount > 0 ? "var(--cb-down)" : "var(--cb-text)" }}>{analytics.emergencyCount} prioritas</b>
        </p>
        <div className="flex flex-wrap gap-2">
          <button type="button" className="cb-btn" onClick={onRefresh} disabled={refreshing}>
            <RefreshCw size={15} className={refreshing ? "animate-spin" : ""} aria-hidden="true" />
            Segarkan
          </button>
          {canRecordMedicalNotes && (
            <button type="button" className="cb-btn" onClick={onNewCase}>
              <Plus size={15} aria-hidden="true" />
              Catat Pasien
            </button>
          )}
          <button type="button" className="cb-btn cb-btn-primary" onClick={() => onGo("queue")}>
            <ClipboardList size={16} aria-hidden="true" />
            Buka Antrian Pasien
          </button>
        </div>
      </motion.div>

      <div className="grid grid-cols-12 gap-4 max-sm:gap-3">
        <section aria-label="Ringkasan klinis dokter" className="col-span-12 grid grid-cols-2 gap-4 max-sm:gap-2.5 md:grid-cols-4">
          <KpiTile i={0} tone="sky" label="Antrian Menunggu" tip="Pasien menunggu pemeriksaan atau catatan awal dokter." value={analytics.waitingCount} format={num} delta={todayDelta} deltaLabel="hari ini vs kemarin" more="Tangani antrian" onMore={() => onGo("queue")}>
            <MiniBars values={analytics.dailyTrend.slice(-3)} delay={0.35} />
          </KpiTile>

          <KpiTile i={1} tone="mint" label="Konsultasi (Bulan)" tip="Total permintaan konsultasi & kunjungan bulan berjalan." value={analytics.monthConsultationsCount} format={num} delta={monthDelta} deltaLabel="vs bulan lalu" more="Riwayat kasus" onMore={() => onGo("queue")}>
            <Spark pts={analytics.dailyTrend} delay={0.35} />
          </KpiTile>

          <KpiTile i={2} tone="lemon" label="Skrining AI Aktif" tip="Jumlah pemilik hewan yang sudah berkonsultasi dengan asisten AI." value={analytics.screeningsCount} format={num} deltaLabel={`${analytics.highPriorityScreeningsCount} DARURAT/SEGERA`} more="Tinjau log AI" onMore={() => onGo("screenings")}>
            <MiniRing share={analytics.triageScore / 100} delay={0.35} />
          </KpiTile>

          <KpiTile i={3} tone="coral" label="Dokter Siaga" tip="Jumlah dokter hewan berstatus siaga praktik." value={analytics.availableDoctorsCount} format={num} deltaLabel={`${analytics.completedCount} kasus selesai`} more="Jadwal praktik" onMore={() => onGo("doctors")}>
            <Equaliser values={analytics.dailyTrend} delay={0.35} />
          </KpiTile>
        </section>

        <Land i={1} className="cb-ocean col-span-12 flex flex-col p-5 max-sm:p-4 md:grid md:grid-cols-2 md:items-center md:gap-x-6 xl:col-span-4 xl:flex" label="Respons triase klinis">
          <header className="mb-3.5 flex min-h-8 items-center md:col-span-2">
            <h2 className="flex items-center gap-1.5 text-[15px] font-semibold">
              Respons Triase Klinis <InfoDot text="Persentase kasus pasien yang sudah ditindaklanjuti atau dijadwalkan oleh dokter." />
            </h2>
          </header>
          <Gauge score={analytics.triageScore} subLabel={`${handled}/${analytics.totalConsultationsCount} kasus ditindaklanjuti`} />
          <div className="flex flex-col xl:contents">
            <div className="mt-4 grid gap-1">
              <h3 className="text-sm font-semibold">
                {analytics.waitingCount === 0 ? "Semua antrian sudah tertangani" : `${analytics.waitingCount} pasien menunggu tindakan`}
              </h3>
              <p className="cb-muted text-[12.5px]">
                {analytics.emergencyCount > 0
                  ? `${analytics.emergencyCount} kasus tergolong DARURAT dan memerlukan prioritas segera.`
                  : "Poli siap menerima konsultasi baru dan tinjauan hasil skrining AI."}
              </p>
            </div>
            <button type="button" onClick={() => onGo("screenings")} className="mt-auto inline-flex items-center gap-1.5 self-start pt-3.5 text-[12.5px] font-semibold underline decoration-[var(--cb-line-2)] underline-offset-[3px] hover:decoration-current">
              Periksa log skrining AI <ArrowRight size={14} aria-hidden="true" />
            </button>
          </div>
        </Land>

        <Land i={2} className="cb-pane col-span-12 p-5 max-sm:p-4 xl:col-span-8" label="Grafik kunjungan dokter">
          <ConsultationChart currentYear={analytics.currentYear} currentMonthIndex={analytics.currentMonthIndex} monthlyConsultations={analytics.monthlyConsultations} />
        </Land>

        <Land i={3} className="cb-pane col-span-12 p-5 max-sm:p-4 xl:col-span-7" label="Jam sibuk poli">
          <Heatmap matrix={analytics.heatmap} />
        </Land>

        <Land i={4} className="cb-pane col-span-12 p-5 max-sm:p-4 xl:col-span-5" label="Distribusi urgensi">
          <Donut parts={analytics.urgencyBreakdown} />
        </Land>
      </div>
    </div>
  );
}

function QueueView({
  consultations,
  analytics,
  canRecordMedicalNotes,
  onOpen,
  onNewCase,
}: {
  consultations: DoctorConsultationItem[];
  analytics: DoctorAnalytics;
  canRecordMedicalNotes: boolean;
  onOpen: (c: DoctorConsultationItem) => void;
  onNewCase: () => void;
}) {
  const [statusFilter, setStatusFilter] = useState<string>("all");
  const [urgencyFilter, setUrgencyFilter] = useState<string>("all");
  const [q, setQ] = useState("");

  const shown = useMemo(() => {
    const query = q.trim().toLowerCase();
    return consultations.filter((c) => {
      if (statusFilter !== "all" && c.status !== statusFilter) return false;
      if (urgencyFilter !== "all" && c.urgency !== urgencyFilter) return false;
      if (query && !`${c.queueCode} ${c.petName} ${c.customerName} ${c.complaint} ${c.doctorName}`.toLowerCase().includes(query)) return false;
      return true;
    });
  }, [consultations, statusFilter, urgencyFilter, q]);

  const stats = [
    { label: "Menunggu", value: analytics.waitingCount, meta: "Perlu respons dokter" },
    { label: "Sedang Ditangani", value: analytics.handlingCount, meta: "Dalam pemeriksaan / observasi" },
    { label: "Dijadwalkan", value: analytics.scheduledCount, meta: "Janji klinik mendatang" },
    { label: "Selesai", value: analytics.completedCount, meta: "Memiliki catatan & edukasi" },
  ];

  return (
    <div className="flex flex-col gap-4">
      <section aria-label="Ringkasan status antrian" className="grid grid-cols-2 gap-4 max-sm:gap-2.5 xl:grid-cols-4">
        {stats.map((s, i) => (
          <motion.div key={s.label} className={`${i === 0 ? "cb-tile cb-sky" : "cb-pane"} grid min-w-0 content-start gap-1.5 rounded-[22px] px-5 py-[18px] max-sm:p-4`} initial={{ opacity: 0, y: 20, scale: 0.985 }} animate={{ opacity: 1, y: 0, scale: 1 }} transition={{ duration: 0.7, ease: EXPO, delay: 0.08 + i * 0.06 }}>
            <p className="cb-muted text-[12.5px] font-semibold">{s.label}</p>
            <p className="text-[24px] font-semibold leading-[1.1] tracking-[-0.025em] max-sm:text-[20px]">
              <Count value={s.value} format={num} duration={1.0} delay={0.2} />
            </p>
            <p className="cb-faint truncate text-[12px]">{s.meta}</p>
          </motion.div>
        ))}
      </section>

      <div className="flex flex-wrap items-center gap-2.5">
        <Segmented
          tabs
          label="Filter status antrian"
          items={[
            { id: "all", label: "Semua" },
            { id: "menunggu", label: "Menunggu" },
            { id: "ditangani", label: "Ditangani" },
            { id: "dijadwalkan", label: "Jadwal" },
            { id: "selesai", label: "Selesai" },
          ]}
          value={statusFilter}
          onChange={setStatusFilter}
        />

        <div className="flex flex-wrap gap-1.5" role="group" aria-label="Filter tingkat urgensi">
          {["all", "DARURAT", "SEGERA", "PANTAU"].map((u) => (
            <button key={u} type="button" aria-pressed={urgencyFilter === u} onClick={() => setUrgencyFilter(u)} className={`h-8 rounded-full px-[13px] text-[12.5px] font-semibold transition-colors ${urgencyFilter === u ? "bg-[var(--cb-pill)] text-[var(--cb-on-pill)]" : "cb-muted bg-[var(--cb-glass-2)] shadow-[inset_0_0_0_1px_var(--cb-line)] hover:text-[var(--cb-text)]"}`}>
              {u === "all" ? "Semua urgensi" : u}
            </button>
          ))}
        </div>

        <label className="relative ml-auto min-w-0 flex-[1_1_220px] sm:max-w-[280px]">
          <span className="sr-only">Cari pasien atau keluhan</span>
          <Search size={16} className="cb-faint pointer-events-none absolute left-[13px] top-1/2 -translate-y-1/2" aria-hidden="true" />
          <input id="doctor-queue-search" name="queue_search" type="search" autoComplete="off" className="cb-input cb-input-pill cb-input-search" placeholder="Cari pasien, hewan, kode..." value={q} onChange={(e) => setQ(e.target.value)} />
        </label>

        {canRecordMedicalNotes && (
          <button type="button" className="cb-btn cb-btn-primary" onClick={onNewCase}>
            <Plus size={15} aria-hidden="true" />
            Catat Pasien
          </button>
        )}
      </div>

      <Land i={2} className="cb-pane overflow-hidden" label="Tabel antrian konsultasi pasien">
        <div className="cb-scroll overflow-x-auto">
          <table className="w-full border-collapse text-[13.5px]">
            <thead>
              <tr className="cb-muted bg-[var(--cb-surface-2)] text-left text-xs">
                <th scope="col" className="whitespace-nowrap border-b border-[var(--cb-line)] py-2.5 pl-5 pr-3.5 font-semibold max-sm:pl-4">Kode &amp; Waktu</th>
                <th scope="col" className="whitespace-nowrap border-b border-[var(--cb-line)] px-3.5 py-2.5 font-semibold">Pasien &amp; Pemilik</th>
                <th scope="col" className="border-b border-[var(--cb-line)] px-3.5 py-2.5 font-semibold max-md:hidden">Keluhan Singkat</th>
                <th scope="col" className="whitespace-nowrap border-b border-[var(--cb-line)] px-3.5 py-2.5 font-semibold">Urgensi</th>
                <th scope="col" className="whitespace-nowrap border-b border-[var(--cb-line)] px-3.5 py-2.5 font-semibold">Status</th>
                <th scope="col" className="whitespace-nowrap border-b border-[var(--cb-line)] py-2.5 pl-3.5 pr-5 font-semibold max-lg:hidden">Dokter</th>
              </tr>
            </thead>
            <tbody>
              {shown.map((c, i) => {
                const um = URGENCY_META[c.urgency] ?? URGENCY_META.PANTAU;
                const sm = STATUS_META[c.status] ?? STATUS_META.menunggu;
                return (
                  <motion.tr
                    key={c.id}
                    tabIndex={0}
                    onClick={() => onOpen(c)}
                    onKeyDown={(e) => {
                      if (e.key === "Enter" || e.key === " ") {
                        e.preventDefault();
                        onOpen(c);
                      }
                    }}
                    className="cb-row cursor-pointer border-b border-[var(--cb-line)] last:border-b-0 focus-visible:outline-offset-[-2px]"
                    initial={{ opacity: 0, y: 8 }}
                    animate={{ opacity: 1, y: 0 }}
                    transition={{ duration: 0.4, ease: CALM, delay: Math.min(i, 10) * 0.03 }}
                  >
                    <td className="h-[58px] whitespace-nowrap py-2 pl-5 pr-3.5 max-sm:pl-4">
                      <b className="block font-semibold tracking-[.01em]">{c.queueCode}</b>
                      <small className="cb-faint text-[11px]">{relTime(c.placedMinutes)}</small>
                    </td>
                    <td className="whitespace-nowrap px-3.5 py-2">
                      <span className="flex items-center gap-2.5">
                        {c.petAvatarUrl ? (
                          <img
                            src={c.petAvatarUrl}
                            alt={c.petName}
                            className="h-9 w-9 shrink-0 rounded-full object-cover ring-1 ring-[var(--cb-line)]"
                            loading="lazy"
                          />
                        ) : (
                          <Avatar initials={initialsOf(c.petName)} hue={c.hue} size={30} />
                        )}
                        <span className="min-w-0">
                          <b className="block font-semibold">{c.petName} <span className="cb-faint font-medium">({c.petType})</span></b>
                          <small className="cb-faint block text-xs">{c.customerName}</small>
                        </span>
                      </span>
                    </td>
                    <td className="max-w-[300px] px-3.5 py-2 max-md:hidden">
                      <p className="line-clamp-2 text-[12.5px] cb-muted">{c.complaint}</p>
                    </td>
                    <td className="whitespace-nowrap px-3.5 py-2">
                      <BadgePill label={um.label} bg={um.bg} fg={um.fg} />
                    </td>
                    <td className="whitespace-nowrap px-3.5 py-2">
                      <BadgePill label={sm.label} bg={sm.bg} fg={sm.fg} />
                    </td>
                    <td className="cb-muted whitespace-nowrap py-2 pl-3.5 pr-5 max-lg:hidden">{c.doctorName}</td>
                  </motion.tr>
                );
              })}
            </tbody>
          </table>
          {shown.length === 0 && (
            <div className="cb-muted grid place-items-center gap-1.5 px-4 py-14 text-center">
              <b className="font-semibold text-[var(--cb-text)]">Belum ada kasus pada filter ini</b>
              <span>Ubah filter di atas atau klik "Catat Pasien" untuk menambahkan kasus baru.</span>
            </div>
          )}
        </div>
      </Land>
    </div>
  );
}

function ScreeningsView({
  screenings,
  canRecordMedicalNotes,
  onOpenThread,
  onEscalate,
}: {
  screenings: AiScreeningThread[];
  canRecordMedicalNotes: boolean;
  onOpenThread: (s: AiScreeningThread) => void;
  onEscalate: (s: AiScreeningThread) => void;
}) {
  const [urgency, setUrgency] = useState<string>("all");
  const [q, setQ] = useState("");

  const shown = useMemo(() => {
    const query = q.trim().toLowerCase();
    return screenings.filter((s) => {
      if (urgency !== "all" && s.latestUrgency !== urgency) return false;
      if (query && !`${s.customerName} ${s.customerEmail} ${s.latestComplaint} ${s.latestReplySnippet}`.toLowerCase().includes(query)) return false;
      return true;
    });
  }, [screenings, urgency, q]);

  return (
    <div className="flex flex-col gap-4">
      <div className="flex flex-wrap items-center gap-2.5">
        <div className="flex flex-wrap gap-1.5" role="group" aria-label="Filter urgensi hasil AI">
          {["all", "DARURAT", "SEGERA", "PANTAU", "UMUM"].map((u) => (
            <button key={u} type="button" aria-pressed={urgency === u} onClick={() => setUrgency(u)} className={`h-8 rounded-full px-[13px] text-[12.5px] font-semibold transition-colors ${urgency === u ? "bg-[var(--cb-pill)] text-[var(--cb-on-pill)]" : "cb-muted bg-[var(--cb-glass-2)] shadow-[inset_0_0_0_1px_var(--cb-line)] hover:text-[var(--cb-text)]"}`}>
              {u === "all" ? "Semua log AI" : u}
            </button>
          ))}
        </div>

        <label className="relative ml-auto min-w-0 flex-[1_1_220px] sm:max-w-[300px]">
          <span className="sr-only">Cari hasil skrining AI</span>
          <Search size={16} className="cb-faint pointer-events-none absolute left-[13px] top-1/2 -translate-y-1/2" aria-hidden="true" />
          <input id="doctor-screening-search" name="screening_search" type="search" autoComplete="off" className="cb-input cb-input-pill cb-input-search" placeholder="Cari pemilik atau gejala..." value={q} onChange={(e) => setQ(e.target.value)} />
        </label>
      </div>

      {shown.length === 0 ? (
        <div className="cb-pane cb-muted grid place-items-center gap-2 px-4 py-14 text-center">
          <Sparkles size={24} aria-hidden="true" />
          <b className="font-semibold text-[var(--cb-text)]">Belum ada log skrining AI yang sesuai</b>
          <span className="text-xs">Percakapan pelanggan dari halaman Konsultasi AI akan muncul otomatis di sini.</span>
        </div>
      ) : (
        <div className="grid grid-cols-1 gap-3.5 md:grid-cols-2">
          {shown.map((s, idx) => {
            const um = URGENCY_META[s.latestUrgency] ?? URGENCY_META.UMUM;
            return (
              <motion.article key={s.customerId} initial={{ opacity: 0, y: 12 }} animate={{ opacity: 1, y: 0 }} transition={{ duration: 0.45, ease: CALM, delay: Math.min(idx, 10) * 0.03 }} className="cb-pane flex flex-col justify-between gap-3 p-4 sm:p-5">
                <div className="flex items-start justify-between gap-3">
                  <div className="flex min-w-0 items-center gap-3">
                    <Avatar initials={initialsOf(s.customerName)} hue={s.hue} size={40} />
                    <div className="min-w-0">
                      <h3 className="truncate text-[15px] font-semibold">{s.customerName}</h3>
                      <p className="cb-faint truncate text-xs">{s.messagesCount} pesan · {relTime(s.updatedMinutes)}</p>
                    </div>
                  </div>
                  <BadgePill label={um.label} bg={um.bg} fg={um.fg} />
                </div>

                <div className="cb-well grid gap-2 rounded-2xl p-3 text-xs">
                  <div>
                    <span className="cb-faint font-semibold">Keluhan terakhir pemilik:</span>
                    <p className="mt-0.5 line-clamp-2 text-[13px] font-medium">{s.latestComplaintSnippet}</p>
                  </div>
                  {s.latestReplySnippet && (
                    <div className="border-t border-dashed border-[var(--cb-line-2)] pt-2">
                      <span className="cb-faint font-semibold">Ringkasan AI BCR Petcare:</span>
                      <p className="mt-0.5 line-clamp-2 cb-muted">{s.latestReplySnippet}</p>
                    </div>
                  )}
                </div>

                <div className="flex flex-wrap items-center justify-end gap-2 pt-1">
                  <button type="button" className="cb-btn cb-btn-sm" onClick={() => onOpenThread(s)}>
                    <MessageSquare size={14} aria-hidden="true" />
                    Lihat Chat AI
                  </button>
                  {canRecordMedicalNotes && (
                    <button type="button" className="cb-btn cb-btn-primary cb-btn-sm" onClick={() => onEscalate(s)}>
                      <Plus size={14} aria-hidden="true" />
                      Tindak Lanjut &amp; Resep
                    </button>
                  )}
                </div>
              </motion.article>
            );
          })}
        </div>
      )}
    </div>
  );
}

function DoctorsView({
  doctors,
  practiceSchedules,
  clinicRoomName,
  products,
  currentUserId,
  canEditAllSchedules,
  schedulesBaseUrl,
  practiceSchedulesBaseUrl,
  onEditDoctor,
  onOpenSlotModal,
  onUpdated,
  toast,
}: {
  doctors: DoctorDirectoryEntry[];
  practiceSchedules: PracticeScheduleSlot[];
  clinicRoomName: string;
  products: DoctorProductOption[];
  currentUserId: number;
  canEditAllSchedules: boolean;
  schedulesBaseUrl: string;
  practiceSchedulesBaseUrl: string;
  onEditDoctor: (d: DoctorDirectoryEntry) => void;
  onOpenSlotModal: (slot: PracticeScheduleSlot | null, defaultDoctorId?: number) => void;
  onUpdated: (dashboard: DoctorBootstrapData, msg: string) => void;
  toast: (t: string) => void;
}) {
  const [prodQ, setProdQ] = useState("");
  const [dayFilter, setDayFilter] = useState<number>(0);
  const [togglingId, setTogglingId] = useState<number | null>(null);
  const [slotBusyId, setSlotBusyId] = useState<number | null>(null);

  const filteredProducts = useMemo(() => {
    const query = prodQ.trim().toLowerCase();
    return products.filter((p) => !query || `${p.name} ${p.category}`.toLowerCase().includes(query));
  }, [products, prodQ]);

  const filteredSlots = useMemo(() => {
    return practiceSchedules.filter((s) => dayFilter === 0 || s.dayOfWeek === dayFilter);
  }, [practiceSchedules, dayFilter]);

  const toggleAvailability = async (doc: DoctorDirectoryEntry) => {
    setTogglingId(doc.id);
    try {
      const res = await fetch(`${schedulesBaseUrl}/${doc.id}`, {
        method: "PATCH",
        headers: { "Content-Type": "application/json", Accept: "application/json", "X-CSRF-TOKEN": getCsrfToken() },
        body: JSON.stringify({ is_available: !doc.isAvailable }),
      });
      const body = await res.json();
      if (!res.ok) throw new Error(String(body?.message || "Gagal memperbarui status praktik."));
      onUpdated(body.dashboard as DoctorBootstrapData, String(body.message || "Status ketersediaan diperbarui."));
    } catch (e) {
      toast(e instanceof Error ? e.message : "Gagal memperbarui status praktik.");
    } finally {
      setTogglingId(null);
    }
  };

  const toggleSlotActive = async (slot: PracticeScheduleSlot) => {
    setSlotBusyId(slot.id);
    try {
      const res = await fetch(`${practiceSchedulesBaseUrl}/${slot.id}`, {
        method: "PATCH",
        headers: { "Content-Type": "application/json", Accept: "application/json", "X-CSRF-TOKEN": getCsrfToken() },
        body: JSON.stringify({ is_active: !slot.isActive }),
      });
      const body = await res.json();
      if (!res.ok) {
        const firstErr = body?.errors && typeof body.errors === "object" ? Object.values(body.errors).flat()[0] : null;
        throw new Error(String(firstErr || body?.message || "Gagal memperbarui status slot."));
      }
      onUpdated(body.dashboard as DoctorBootstrapData, String(body.message || "Status slot diperbarui."));
    } catch (e) {
      toast(e instanceof Error ? e.message : "Gagal memperbarui slot.");
    } finally {
      setSlotBusyId(null);
    }
  };

  const deleteSlot = async (slot: PracticeScheduleSlot) => {
    setSlotBusyId(slot.id);
    try {
      const res = await fetch(`${practiceSchedulesBaseUrl}/${slot.id}`, {
        method: "DELETE",
        headers: { Accept: "application/json", "X-CSRF-TOKEN": getCsrfToken() },
      });
      const body = await res.json();
      if (!res.ok) throw new Error(String(body?.message || "Gagal menghapus slot."));
      onUpdated(body.dashboard as DoctorBootstrapData, String(body.message || "Slot jadwal dihapus."));
    } catch (e) {
      toast(e instanceof Error ? e.message : "Gagal menghapus slot.");
    } finally {
      setSlotBusyId(null);
    }
  };

  return (
    <div className="flex flex-col gap-5">
      <div className="grid grid-cols-1 gap-4 md:grid-cols-2">
        {doctors.map((doc, idx) => {
          const canEdit = canEditAllSchedules || doc.id === currentUserId;
          return (
            <motion.article key={doc.id} initial={{ opacity: 0, y: 12 }} animate={{ opacity: 1, y: 0 }} transition={{ duration: 0.45, ease: CALM, delay: idx * 0.05 }} className="cb-pane flex flex-col justify-between gap-4 p-5">
              <div className="flex items-start justify-between gap-3">
                <div className="flex min-w-0 items-center gap-3.5">
                  <Avatar initials={initialsOf(doc.name)} hue={doc.hue} size={48} />
                  <div className="min-w-0">
                    <span className="cb-faint text-[11px] font-semibold">{doc.title}</span>
                    <h3 className="truncate text-[16px] font-bold">{doc.name}</h3>
                    <p className="text-xs font-semibold" style={{ color: "var(--cb-primary-ink)" }}>{doc.specialization}</p>
                  </div>
                </div>
                <BadgePill
                  label={doc.isAvailable ? "Siaga Praktik" : "Sedang Istirahat"}
                  bg={doc.isAvailable ? "var(--cb-up-soft)" : "var(--cb-warn-soft)"}
                  fg={doc.isAvailable ? "var(--cb-up)" : "var(--cb-warn)"}
                />
              </div>

              {doc.bio && <p className="cb-muted text-[13px] leading-relaxed">{doc.bio}</p>}

              <dl className="cb-well m-0 grid grid-cols-2 gap-2.5 rounded-2xl p-3.5 text-xs">
                <div>
                  <dt className="cb-faint">Jadwal Hari</dt>
                  <dd className="m-0 font-semibold">{doc.practiceDays}</dd>
                </div>
                <div>
                  <dt className="cb-faint">Jam Praktik</dt>
                  <dd className="m-0 font-semibold">{doc.practiceHours}</dd>
                </div>
                <div>
                  <dt className="cb-faint">Ruang Praktik Klinik</dt>
                  <dd className="m-0 font-semibold">{clinicRoomName}</dd>
                </div>
                <div>
                  <dt className="cb-faint">Nomor SIP</dt>
                  <dd className="m-0 truncate font-semibold">{doc.sipNumber}</dd>
                </div>
              </dl>

              {canEdit && (
                <div className="flex flex-wrap items-center justify-end gap-2 border-t border-[var(--cb-line)] pt-3">
                  <button type="button" disabled={togglingId === doc.id} onClick={() => toggleAvailability(doc)} className="cb-btn cb-btn-sm">
                    <UserCheck size={14} aria-hidden="true" />
                    {doc.isAvailable ? "Set Istirahat" : "Aktifkan Siaga"}
                  </button>
                  <button type="button" onClick={() => onEditDoctor(doc)} className="cb-btn cb-btn-primary cb-btn-sm">
                    <Pencil size={13} aria-hidden="true" />
                    Atur Jadwal
                  </button>
                </div>
              )}
            </motion.article>
          );
        })}
      </div>

      <section className="cb-pane grid gap-4 p-5" aria-label="Slot jadwal praktik dokter di 1 ruang klinik">
        <div className="flex flex-wrap items-center justify-between gap-3">
          <div>
            <div className="flex flex-wrap items-center gap-2">
              <h2 className="text-[16px] font-semibold">Jadwal Praktik Terstruktur</h2>
              <span className="rounded-full bg-[var(--cb-primary-soft)] px-2.5 py-0.5 text-[11px] font-bold text-[var(--cb-primary-ink)]">
                1 Ruang Klinik · {clinicRoomName}
              </span>
            </div>
            <p className="cb-faint mt-0.5 text-xs">
              Seluruh dokter bergilir memakai {clinicRoomName}. Sistem otomatis menolak slot aktif yang bertabrakan jamnya.
            </p>
          </div>
          <button type="button" onClick={() => onOpenSlotModal(null, currentUserId)} className="cb-btn cb-btn-primary cb-btn-sm">
            <Plus size={14} aria-hidden="true" />
            Tambah Slot Praktik
          </button>
        </div>

        <div className="flex flex-wrap gap-1.5" role="group" aria-label="Filter hari praktik">
          {[
            { d: 0, label: "Semua" },
            { d: 1, label: "Senin" },
            { d: 2, label: "Selasa" },
            { d: 3, label: "Rabu" },
            { d: 4, label: "Kamis" },
            { d: 5, label: "Jumat" },
            { d: 6, label: "Sabtu" },
            { d: 7, label: "Minggu" },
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

        <div className="overflow-x-auto rounded-2xl border border-[var(--cb-line)] bg-[var(--cb-glass-2)]">
          <table className="w-full border-collapse text-left text-[13px]">
            <thead>
              <tr className="border-b border-[var(--cb-line)] text-[11px] font-bold uppercase tracking-wider text-[var(--cb-muted)]">
                <th className="px-4 py-3">Hari &amp; Jam</th>
                <th className="px-4 py-3">Dokter</th>
                <th className="px-4 py-3 max-sm:hidden">Ruang</th>
                <th className="px-4 py-3">Kuota</th>
                <th className="px-4 py-3">Status</th>
                <th className="px-4 py-3 text-right">Aksi</th>
              </tr>
            </thead>
            <tbody>
              {filteredSlots.length === 0 ? (
                <tr>
                  <td colSpan={6} className="cb-faint px-4 py-8 text-center text-xs">
                    Belum ada slot praktik pada filter hari ini.
                  </td>
                </tr>
              ) : (
                filteredSlots.map((slot) => {
                  const canManageSlot = canEditAllSchedules || slot.doctorId === currentUserId;
                  return (
                    <tr key={slot.id} className="border-b border-[var(--cb-line)] last:border-b-0">
                      <td className="px-4 py-3">
                        <div className="font-semibold">{slot.dayLabel}</div>
                        <div className="cb-faint text-xs tabular-nums">{slot.timeRangeLabel}</div>
                        {slot.notes && <div className="cb-faint text-[11px] mt-0.5">{slot.notes}</div>}
                      </td>
                      <td className="px-4 py-3 font-medium">{slot.doctorName}</td>
                      <td className="px-4 py-3 text-xs cb-muted max-sm:hidden">{slot.roomName}</td>
                      <td className="px-4 py-3 tabular-nums font-semibold">{slot.quota} pasien</td>
                      <td className="px-4 py-3">
                        <BadgePill
                          label={slot.isActive ? "Aktif" : "Nonaktif"}
                          bg={slot.isActive ? "var(--cb-up-soft)" : "var(--cb-warn-soft)"}
                          fg={slot.isActive ? "var(--cb-up)" : "var(--cb-warn)"}
                        />
                      </td>
                      <td className="px-4 py-3 text-right">
                        {canManageSlot ? (
                          <div className="inline-flex items-center gap-1.5">
                            <button
                              type="button"
                              disabled={slotBusyId === slot.id}
                              onClick={() => toggleSlotActive(slot)}
                              className="cb-btn cb-btn-sm"
                              title={slot.isActive ? "Nonaktifkan slot" : "Aktifkan slot"}
                            >
                              {slot.isActive ? "Nonaktifkan" : "Aktifkan"}
                            </button>
                            <button
                              type="button"
                              disabled={slotBusyId === slot.id}
                              onClick={() => onOpenSlotModal(slot)}
                              className="cb-btn cb-btn-sm"
                            >
                              <Pencil size={12} aria-hidden="true" />
                              Ubah
                            </button>
                            <button
                              type="button"
                              disabled={slotBusyId === slot.id}
                              onClick={() => deleteSlot(slot)}
                              aria-label={`Hapus slot ${slot.dayLabel} ${slot.timeRangeLabel}`}
                              className="cb-btn cb-btn-sm text-[var(--cb-down)]"
                            >
                              <Trash2 size={12} aria-hidden="true" />
                            </button>
                          </div>
                        ) : (
                          <span className="cb-faint text-xs">Terkunci</span>
                        )}
                      </td>
                    </tr>
                  );
                })
              )}
            </tbody>
          </table>
        </div>
      </section>

      <section className="cb-pane grid gap-3.5 p-5" aria-label="Referensi produk gerai untuk rekomendasi dokter">
        <div className="flex flex-wrap items-center justify-between gap-3">
          <div>
            <h2 className="text-[16px] font-semibold">Stok Produk Gerai (Referensi Resep &amp; Saran)</h2>
            <p className="cb-faint text-xs">Dokter dapat merekomendasikan produk di bawah langsung pada catatan konsultasi pasien.</p>
          </div>
          <label className="relative w-full sm:w-64">
            <span className="sr-only">Cari referensi produk gerai</span>
            <Search size={16} className="cb-faint pointer-events-none absolute left-3 top-1/2 -translate-y-1/2" aria-hidden="true" />
            <input id="doctor-product-ref-search" name="product_ref_search" type="search" autoComplete="off" className="cb-input cb-input-pill cb-input-search" placeholder="Cari vitamin, shampo, pakan..." value={prodQ} onChange={(e) => setProdQ(e.target.value)} />
          </label>
        </div>

        <div className="grid grid-cols-1 gap-2.5 sm:grid-cols-2 lg:grid-cols-3">
          {filteredProducts.slice(0, 9).map((p) => (
            <div key={p.id} className="flex items-center justify-between gap-3 rounded-2xl bg-[var(--cb-glass-2)] px-3.5 py-2.5 shadow-[inset_0_0_0_1px_var(--cb-line)]">
              <div className="min-w-0">
                <span className="cb-faint block text-[11px] font-semibold">{p.category}</span>
                <b className="block truncate text-[13px] font-semibold">{p.name}</b>
                <small className="font-semibold" style={{ color: "var(--cb-primary-ink)" }}>{money(p.price)}</small>
              </div>
              <BadgePill
                label={p.stock > 0 ? `Stok ${p.stock}` : "Habis"}
                bg={p.stock > 5 ? "var(--cb-up-soft)" : p.stock > 0 ? "var(--cb-warn-soft)" : "var(--cb-down-soft)"}
                fg={p.stock > 5 ? "var(--cb-up)" : p.stock > 0 ? "var(--cb-warn)" : "var(--cb-down)"}
              />
            </div>
          ))}
        </div>
      </section>
    </div>
  );
}

/* =========================================================================
   Slide-over Drawers (Sheet, ConsultationSheet, NewCaseSheet, ScreeningThreadSheet, ScheduleEditSheet)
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
          <motion.div role="dialog" aria-modal="true" aria-label={typeof title === "string" ? title : "Panel Detail"} className="cb-float absolute bottom-3 right-3 top-3 flex w-[min(490px,calc(100vw-24px))] flex-col overflow-hidden rounded-[28px] max-sm:inset-0 max-sm:w-full max-sm:rounded-none" initial={{ x: "105%" }} animate={{ x: 0 }} exit={{ x: "105%" }} transition={{ duration: 0.5, ease: EXPO }}>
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

function ConsultationSheet({
  consultation,
  doctors,
  products,
  statuses,
  urgencies,
  baseUrl,
  canRecordMedicalNotes,
  onClose,
  onUpdated,
  toast,
}: {
  consultation: DoctorConsultationItem | null;
  doctors: DoctorDirectoryEntry[];
  products: DoctorProductOption[];
  statuses: string[];
  urgencies: string[];
  baseUrl: string | null;
  canRecordMedicalNotes: boolean;
  onClose: () => void;
  onUpdated: (c: DoctorConsultationItem, dashboard: DoctorBootstrapData, msg: string) => void;
  toast: (t: string) => void;
}) {
  const [status, setStatus] = useState("menunggu");
  const [urgency, setUrgency] = useState("PANTAU");
  const [doctorId, setDoctorId] = useState<string>("");
  const [scheduledAt, setScheduledAt] = useState("");
  const [doctorNotes, setDoctorNotes] = useState("");
  const [actionPlan, setActionPlan] = useState("");
  const [productId, setProductId] = useState<string>("");
  const [dosage, setDosage] = useState("");
  const [replyText, setReplyText] = useState("");
  const [sendingReply, setSendingReply] = useState(false);
  const [saving, setSaving] = useState(false);
  const [err, setErr] = useState<string | null>(null);

  useEffect(() => {
    if (!consultation) return;
    setErr(null);
    setStatus(consultation.status);
    setUrgency(consultation.urgency);
    setDoctorId(consultation.doctorId ? String(consultation.doctorId) : "");
    setScheduledAt(consultation.scheduledAt ?? "");
    setDoctorNotes(consultation.doctorNotes ?? "");
    setActionPlan(consultation.actionPlan ?? "");
    setProductId(consultation.recommendedProductId ? String(consultation.recommendedProductId) : "");
    setDosage(consultation.recommendedDosage ?? "");
    setReplyText("");
  }, [consultation]);

  const sendReply = async () => {
    if (!consultation || !baseUrl || !canRecordMedicalNotes || !replyText.trim()) return;
    setSendingReply(true);
    setErr(null);
    try {
      const res = await fetch(`${baseUrl}/${consultation.id}/messages`, {
        method: "POST",
        headers: { "Content-Type": "application/json", Accept: "application/json", "X-CSRF-TOKEN": getCsrfToken() },
        body: JSON.stringify({ message: replyText.trim() }),
      });
      const body = await res.json();
      if (!res.ok) {
        const firstErr = body?.errors && typeof body.errors === "object" ? Object.values(body.errors).flat()[0] : null;
        throw new Error(String(firstErr || body?.message || "Gagal mengirim balasan."));
      }
      setReplyText("");
      onUpdated(body.consultation as DoctorConsultationItem, body.dashboard as DoctorBootstrapData, String(body.message || "Balasan terkirim."));
    } catch (e2) {
      const msg = e2 instanceof Error ? e2.message : "Gagal mengirim balasan.";
      setErr(msg);
      toast(msg);
    } finally {
      setSendingReply(false);
    }
  };

  const handleSave = async (e: FormEvent) => {
    e.preventDefault();
    if (!consultation || !baseUrl || !canRecordMedicalNotes) return;
    setErr(null);
    setSaving(true);
    try {
      const res = await fetch(`${baseUrl}/${consultation.id}`, {
        method: "PATCH",
        headers: { "Content-Type": "application/json", Accept: "application/json", "X-CSRF-TOKEN": getCsrfToken() },
        body: JSON.stringify({
          status,
          urgency,
          doctor_id: doctorId ? Number(doctorId) : null,
          scheduled_at: scheduledAt || null,
          doctor_notes: doctorNotes.trim() || null,
          action_plan: actionPlan.trim() || null,
          recommended_product_id: productId ? Number(productId) : null,
          recommended_dosage: dosage.trim() || null,
        }),
      });
      const body = await res.json();
      if (!res.ok) {
        const firstErr = body?.errors && typeof body.errors === "object" ? Object.values(body.errors).flat()[0] : null;
        throw new Error(String(firstErr || body?.message || "Gagal menyimpan catatan dokter."));
      }
      onUpdated(body.consultation as DoctorConsultationItem, body.dashboard as DoctorBootstrapData, String(body.message || "Catatan klinis disimpan."));
    } catch (e2) {
      const msg = e2 instanceof Error ? e2.message : "Gagal menyimpan.";
      setErr(msg);
      toast(msg);
    } finally {
      setSaving(false);
    }
  };

  const c = consultation;
  const um = c ? URGENCY_META[c.urgency] ?? URGENCY_META.PANTAU : URGENCY_META.PANTAU;

  return (
    <Sheet
      open={!!c}
      onClose={onClose}
      title={c ? `${c.petName} · ${c.queueCode}` : "Detail Pasien"}
      footer={
        c && (
          <>
            <button type="button" className="cb-btn cb-btn-ghost" onClick={onClose} disabled={saving}>Tutup</button>
            {canRecordMedicalNotes && (
              <button type="submit" form="doctor-consultation-update-form" className="cb-btn cb-btn-primary" disabled={saving}>
                {saving ? "Menyimpan..." : "Simpan Catatan Dokter"}
              </button>
            )}
          </>
        )
      }
    >
      {c && (
        <>
          <div className="flex flex-wrap items-center gap-2 text-xs">
            <BadgePill label={um.label} bg={um.bg} fg={um.fg} />
            <span className="cb-well rounded-full px-2.5 py-0.5 font-semibold">{c.visitType}</span>
            <span className="cb-faint">{c.createdAtLabel} WIB</span>
          </div>

          <section className="grid grid-cols-2 gap-3">
            <div className="cb-well flex items-center gap-3 rounded-2xl p-3">
              {c.petAvatarUrl && (
                <img
                  src={c.petAvatarUrl}
                  alt={c.petName}
                  className="h-11 w-11 shrink-0 rounded-full object-cover ring-1 ring-[var(--cb-line)]"
                />
              )}
              <div className="min-w-0">
                <span className="cb-faint block text-[11px] font-semibold">Hewan Peliharaan</span>
                <b className="text-[13.5px]">{c.petName} ({c.petType})</b>
                <p className="cb-muted text-xs">{c.petAge || "Usia belum dicatat"}</p>
              </div>
            </div>
            <div className="cb-well rounded-2xl p-3">
              <span className="cb-faint block text-[11px] font-semibold">Pemilik</span>
              <b className="text-[13.5px]">{c.customerName}</b>
              <p className="cb-muted text-xs">{c.scheduledAtLabel ? `Jadwal: ${c.scheduledAtLabel}` : "Tanpa jadwal klinik"}</p>
            </div>
          </section>

          <section className="rounded-2xl bg-[var(--cb-glass-2)] p-3.5 shadow-[inset_0_0_0_1px_var(--cb-line)]">
            <h3 className="cb-faint mb-1 text-xs font-semibold">Keluhan Utama</h3>
            <p className="text-[13.5px] leading-relaxed">{c.complaint}</p>
          </section>

          <form id="doctor-consultation-update-form" onSubmit={handleSave} className="grid gap-3 border-t border-[var(--cb-line)] pt-4">
            {!canRecordMedicalNotes && (
              <div role="status" className="rounded-2xl px-3.5 py-2.5 text-xs font-semibold" style={{ background: "var(--cb-warn-soft)", color: "var(--cb-warn)" }}>
                Hanya Dokter Hewan yang berwenang mencatat atau mengubah catatan klinis &amp; rekam medis.
              </div>
            )}
            {err && (
              <div role="alert" className="rounded-2xl px-3.5 py-2.5 text-xs font-semibold" style={{ background: "var(--cb-down-soft)", color: "var(--cb-down)" }}>{err}</div>
            )}

            <div className="grid grid-cols-2 gap-3">
              <label className="grid gap-1">
                <span className="cb-muted text-xs font-semibold">Status Penanganan</span>
                <select id="cons-status" name="status" className="cb-input" value={status} onChange={(e) => setStatus(e.target.value)}>
                  {statuses.map((s) => (
                    <option key={s} value={s}>{STATUS_META[s]?.label ?? s}</option>
                  ))}
                </select>
              </label>

              <label className="grid gap-1">
                <span className="cb-muted text-xs font-semibold">Tingkat Urgensi</span>
                <select id="cons-urgency" name="urgency" className="cb-input" value={urgency} onChange={(e) => setUrgency(e.target.value)}>
                  {urgencies.map((u) => (
                    <option key={u} value={u}>{u}</option>
                  ))}
                </select>
              </label>
            </div>

            <div className="grid grid-cols-2 gap-3">
              <label className="grid gap-1">
                <span className="cb-muted text-xs font-semibold">Dokter Penanggung Jawab</span>
                <select id="cons-doctor" name="doctor_id" className="cb-input" value={doctorId} onChange={(e) => setDoctorId(e.target.value)}>
                  <option value="">-- Pilih Dokter --</option>
                  {doctors.map((d) => (
                    <option key={d.id} value={d.id}>{d.name}</option>
                  ))}
                </select>
              </label>

              <label className="grid gap-1">
                <span className="cb-muted text-xs font-semibold">Jadwal Kunjungan</span>
                <input id="cons-scheduled" name="scheduled_at" type="datetime-local" className="cb-input" value={scheduledAt} onChange={(e) => setScheduledAt(e.target.value)} />
              </label>
            </div>

            <label className="grid gap-1">
              <span className="cb-muted text-xs font-semibold">Catatan Klinis / Diagnosis Awal Dokter</span>
              <textarea id="cons-notes" name="doctor_notes" rows={3} className="cb-textarea" placeholder="Temuan pemeriksaan, tanda vital, dugaan medis..." value={doctorNotes} onChange={(e) => setDoctorNotes(e.target.value)} maxLength={3000} />
            </label>

            <label className="grid gap-1">
              <span className="cb-muted text-xs font-semibold">Rencana Tindakan &amp; Perawatan di Rumah</span>
              <textarea id="cons-plan" name="action_plan" rows={2} className="cb-textarea" placeholder="Panduan hidrasi, isolasi, jadwal kontrol ulang..." value={actionPlan} onChange={(e) => setActionPlan(e.target.value)} maxLength={3000} />
            </label>

            <div className="grid gap-3 sm:grid-cols-2">
              <label className="grid gap-1">
                <span className="cb-muted text-xs font-semibold">Rekomendasi Produk Gerai</span>
                <select id="cons-product" name="recommended_product_id" className="cb-input" value={productId} onChange={(e) => setProductId(e.target.value)}>
                  <option value="">Tidak ada rekomendasi</option>
                  {products.map((p) => (
                    <option key={p.id} value={p.id}>{p.name} (Stok {p.stock})</option>
                  ))}
                </select>
              </label>

              <label className="grid gap-1">
                <span className="cb-muted text-xs font-semibold">Dosis / Aturan Pakai</span>
                <input id="cons-dosage" name="recommended_dosage" autoComplete="off" className="cb-input" placeholder="Misal: 1x sehari sesudah makan" value={dosage} onChange={(e) => setDosage(e.target.value)} maxLength={160} />
              </label>
            </div>
          </form>

          <section className="grid gap-2.5 border-t border-[var(--cb-line)] pt-4" aria-label="Diskusi dua arah dengan pemilik hewan">
            <div className="flex items-center justify-between gap-2">
              <h3 className="text-xs font-bold uppercase tracking-wider text-[var(--cb-muted)]">Diskusi Dua Arah dengan Customer</h3>
              <span className="cb-faint text-[11px]">{c.messages?.length ?? 0} pesan</span>
            </div>

            <div className="cb-well grid max-h-56 gap-2 overflow-y-auto rounded-2xl p-3">
              {(!c.messages || c.messages.length === 0) ? (
                <p className="cb-faint text-xs">Belum ada pesan lanjutan.</p>
              ) : (
                c.messages.map((m) => (
                  <div
                    key={m.id}
                    className={`rounded-xl px-3 py-2 text-xs ${
                      m.senderRole === "dokter"
                        ? "ml-4 bg-[var(--cb-primary-soft)] text-[var(--cb-primary-ink)]"
                        : "mr-4 bg-[var(--cb-glass-3)] text-[var(--cb-text)]"
                    }`}
                  >
                    <div className="mb-0.5 flex items-center justify-between gap-2 text-[10px] font-bold opacity-80">
                      <span>{m.senderName} ({m.senderRole === "dokter" ? "Dokter" : "Customer"})</span>
                      <span>{m.timeLabel}</span>
                    </div>
                    <p className="whitespace-pre-wrap break-words leading-relaxed">{m.message}</p>
                  </div>
                ))
              )}
            </div>

            {canRecordMedicalNotes && (
              <div className="flex gap-2">
                <input
                  type="text"
                  maxLength={2000}
                  value={replyText}
                  onChange={(e) => setReplyText(e.target.value)}
                  placeholder="Tulis balasan atau instruksi tindak lanjut..."
                  className="cb-input flex-1 text-xs"
                  onKeyDown={(e) => {
                    if (e.key === "Enter") {
                      e.preventDefault();
                      sendReply();
                    }
                  }}
                />
                <button
                  type="button"
                  disabled={sendingReply || !replyText.trim()}
                  onClick={sendReply}
                  className="cb-btn cb-btn-primary cb-btn-sm shrink-0"
                >
                  {sendingReply ? "Mengirim..." : "Balas"}
                </button>
              </div>
            )}
          </section>
        </>
      )}
    </Sheet>
  );
}

function NewConsultationSheet({
  open,
  prefill,
  petTypes,
  urgencies,
  visitTypes,
  products,
  storeUrl,
  onClose,
  onCreated,
  toast,
}: {
  open: boolean;
  prefill: Partial<{ customerId: number; customerName: string; urgency: string; complaint: string; visitType: string }> | null;
  petTypes: string[];
  urgencies: string[];
  visitTypes: string[];
  products: DoctorProductOption[];
  storeUrl: string | null;
  onClose: () => void;
  onCreated: (c: DoctorConsultationItem, dashboard: DoctorBootstrapData, msg: string) => void;
  toast: (t: string) => void;
}) {
  const [customerName, setCustomerName] = useState("");
  const [petName, setPetName] = useState("");
  const [petType, setPetType] = useState(petTypes[0] ?? "Kucing");
  const [petAge, setPetAge] = useState("");
  const [urgency, setUrgency] = useState("SEGERA");
  const [visitType, setVisitType] = useState(visitTypes[0] ?? "Janji Klinik");
  const [complaint, setComplaint] = useState("");
  const [doctorNotes, setDoctorNotes] = useState("");
  const [productId, setProductId] = useState("");
  const [dosage, setDosage] = useState("");
  const [saving, setSaving] = useState(false);
  const [err, setErr] = useState<string | null>(null);

  useEffect(() => {
    if (!open) return;
    setErr(null);
    setCustomerName(prefill?.customerName ?? "");
    setPetName("");
    setPetType(petTypes[0] ?? "Kucing");
    setPetAge("");
    setUrgency(prefill?.urgency && urgencies.includes(prefill.urgency) ? prefill.urgency : "PANTAU");
    setVisitType(prefill?.visitType ?? visitTypes[0] ?? "Janji Klinik");
    setComplaint(prefill?.complaint ?? "");
    setDoctorNotes("");
    setProductId("");
    setDosage("");
  }, [open, prefill, petTypes, urgencies, visitTypes]);

  const handleSubmit = async (e: FormEvent) => {
    e.preventDefault();
    if (!storeUrl) return;
    setErr(null);
    setSaving(true);
    try {
      const res = await fetch(storeUrl, {
        method: "POST",
        headers: { "Content-Type": "application/json", Accept: "application/json", "X-CSRF-TOKEN": getCsrfToken() },
        body: JSON.stringify({
          customer_id: prefill?.customerId ?? null,
          customer_name: customerName.trim(),
          pet_name: petName.trim(),
          pet_type: petType,
          pet_age: petAge.trim() || null,
          urgency,
          status: doctorNotes.trim() ? "ditangani" : "menunggu",
          visit_type: visitType,
          complaint: complaint.trim(),
          doctor_notes: doctorNotes.trim() || null,
          recommended_product_id: productId ? Number(productId) : null,
          recommended_dosage: dosage.trim() || null,
        }),
      });
      const body = await res.json();
      if (!res.ok) {
        const firstErr = body?.errors && typeof body.errors === "object" ? Object.values(body.errors).flat()[0] : null;
        throw new Error(String(firstErr || body?.message || "Gagal mencatat pasien."));
      }
      onCreated(body.consultation as DoctorConsultationItem, body.dashboard as DoctorBootstrapData, String(body.message || "Pasien dicatat."));
      onClose();
    } catch (e2) {
      const msg = e2 instanceof Error ? e2.message : "Gagal menyimpan data pasien.";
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
      title="Catat Konsultasi Pasien Baru"
      footer={
        <>
          <button type="button" className="cb-btn cb-btn-ghost" onClick={onClose} disabled={saving}>Batal</button>
          <button type="submit" form="doctor-new-case-form" className="cb-btn cb-btn-primary" disabled={saving}>
            {saving ? "Menyimpan..." : "Simpan ke Antrian"}
          </button>
        </>
      }
    >
      <form id="doctor-new-case-form" onSubmit={handleSubmit} className="grid gap-3.5">
        {err && <div role="alert" className="rounded-2xl px-3.5 py-2.5 text-xs font-semibold" style={{ background: "var(--cb-down-soft)", color: "var(--cb-down)" }}>{err}</div>}

        <label className="grid gap-1">
          <span className="cb-muted text-xs font-semibold">Nama Pemilik</span>
          <input id="new-cons-customer" name="customer_name" autoComplete="off" className="cb-input" placeholder="Nama pemilik hewan" value={customerName} onChange={(e) => setCustomerName(e.target.value)} maxLength={120} required />
        </label>

        <div className="grid grid-cols-2 gap-3">
          <label className="grid gap-1">
            <span className="cb-muted text-xs font-semibold">Nama Hewan</span>
            <input id="new-cons-pet" name="pet_name" autoComplete="off" className="cb-input" placeholder="Misal: Mochi" value={petName} onChange={(e) => setPetName(e.target.value)} maxLength={80} required />
          </label>
          <label className="grid gap-1">
            <span className="cb-muted text-xs font-semibold">Jenis Hewan</span>
            <select id="new-cons-type" name="pet_type" className="cb-input" value={petType} onChange={(e) => setPetType(e.target.value)}>
              {petTypes.map((pt) => <option key={pt} value={pt}>{pt}</option>)}
            </select>
          </label>
        </div>

        <div className="grid grid-cols-3 gap-3">
          <label className="grid gap-1">
            <span className="cb-muted text-xs font-semibold">Usia (Opsional)</span>
            <input id="new-cons-age" name="pet_age" autoComplete="off" className="cb-input" placeholder="2 tahun" value={petAge} onChange={(e) => setPetAge(e.target.value)} maxLength={60} />
          </label>
          <label className="grid gap-1">
            <span className="cb-muted text-xs font-semibold">Urgensi</span>
            <select id="new-cons-urgency" name="urgency" className="cb-input" value={urgency} onChange={(e) => setUrgency(e.target.value)}>
              {urgencies.map((u) => <option key={u} value={u}>{u}</option>)}
            </select>
          </label>
          <label className="grid gap-1">
            <span className="cb-muted text-xs font-semibold">Sumber</span>
            <select id="new-cons-visit" name="visit_type" className="cb-input" value={visitType} onChange={(e) => setVisitType(e.target.value)}>
              {visitTypes.map((vt) => <option key={vt} value={vt}>{vt}</option>)}
            </select>
          </label>
        </div>

        <label className="grid gap-1">
          <span className="cb-muted text-xs font-semibold">Keluhan / Gejala Utama</span>
          <textarea id="new-cons-complaint" name="complaint" rows={3} className="cb-textarea" placeholder="Jelaskan keluhan klinis yang disampaikan pemilik..." value={complaint} onChange={(e) => setComplaint(e.target.value)} maxLength={2000} required />
        </label>

        <label className="grid gap-1">
          <span className="cb-muted text-xs font-semibold">Catatan Awal Dokter (Opsional)</span>
          <textarea id="new-cons-notes" name="doctor_notes" rows={2} className="cb-textarea" placeholder="Jika langsung diperiksa, tulis evaluasi atau saran awal..." value={doctorNotes} onChange={(e) => setDoctorNotes(e.target.value)} maxLength={3000} />
        </label>

        <div className="grid grid-cols-2 gap-3">
          <label className="grid gap-1">
            <span className="cb-muted text-xs font-semibold">Produk Rekomendasi</span>
            <select id="new-cons-product" name="recommended_product_id" className="cb-input" value={productId} onChange={(e) => setProductId(e.target.value)}>
              <option value="">Tanpa produk</option>
              {products.map((p) => <option key={p.id} value={p.id}>{p.name}</option>)}
            </select>
          </label>
          <label className="grid gap-1">
            <span className="cb-muted text-xs font-semibold">Dosis / Catatan</span>
            <input id="new-cons-dosage" name="recommended_dosage" autoComplete="off" className="cb-input" placeholder="2x sehari" value={dosage} onChange={(e) => setDosage(e.target.value)} maxLength={160} />
          </label>
        </div>
      </form>
    </Sheet>
  );
}

function ScreeningThreadSheet({
  thread,
  canRecordMedicalNotes,
  onClose,
  onEscalate,
}: {
  thread: AiScreeningThread | null;
  canRecordMedicalNotes: boolean;
  onClose: () => void;
  onEscalate: (t: AiScreeningThread) => void;
}) {
  return (
    <Sheet
      open={!!thread}
      onClose={onClose}
      title={thread ? `Log AI · ${thread.customerName}` : "Log Skrining AI"}
      footer={
        thread && (
          <>
            <button type="button" className="cb-btn cb-btn-ghost" onClick={onClose}>Tutup</button>
            {canRecordMedicalNotes && (
              <button type="button" className="cb-btn cb-btn-primary" onClick={() => onEscalate(thread)}>
                <Plus size={15} aria-hidden="true" />
                Tindak Lanjut ke Antrian
              </button>
            )}
          </>
        )
      }
    >
      {thread && (
        <div className="grid gap-3">
          <div className="flex items-center justify-between text-xs">
            <BadgePill label={URGENCY_META[thread.latestUrgency]?.label ?? thread.latestUrgency} bg={URGENCY_META[thread.latestUrgency]?.bg ?? "var(--cb-well)"} fg={URGENCY_META[thread.latestUrgency]?.fg ?? "var(--cb-muted)"} />
            <span className="cb-faint">{thread.updatedAtLabel} WIB</span>
          </div>
          <div className="grid gap-2.5">
            {thread.messages.map((m) => {
              const isUser = m.role === "user";
              return (
                <div key={m.id} className={`rounded-2xl p-3 text-[13px] leading-relaxed ${isUser ? "ml-6 bg-[var(--cb-primary-soft)]" : "mr-6 bg-[var(--cb-glass-2)] shadow-[inset_0_0_0_1px_var(--cb-line)]"}`}>
                  <div className="mb-1 flex items-center justify-between text-[11px] font-semibold">
                    <span style={{ color: isUser ? "var(--cb-primary-ink)" : "var(--cb-muted)" }}>{isUser ? thread.customerName : "Asisten AI BCR Petcare"}</span>
                    <span className="cb-faint">{m.timeLabel}</span>
                  </div>
                  <p className="whitespace-pre-line">{m.content}</p>
                </div>
              );
            })}
          </div>
        </div>
      )}
    </Sheet>
  );
}

function ScheduleEditSheet({
  doctor,
  baseUrl,
  onClose,
  onSaved,
  toast,
}: {
  doctor: DoctorDirectoryEntry | null;
  baseUrl: string;
  onClose: () => void;
  onSaved: (dashboard: DoctorBootstrapData, msg: string) => void;
  toast: (t: string) => void;
}) {
  const [title, setTitle] = useState("");
  const [sipNumber, setSipNumber] = useState("");
  const [specialization, setSpecialization] = useState("");
  const [practiceDays, setPracticeDays] = useState("");
  const [practiceHours, setPracticeHours] = useState("");
  const [roomName, setRoomName] = useState("");
  const [isAvailable, setIsAvailable] = useState(true);
  const [bio, setBio] = useState("");
  const [saving, setSaving] = useState(false);

  useEffect(() => {
    if (!doctor) return;
    setTitle(doctor.title);
    setSipNumber(doctor.sipNumber === "Belum diatur" ? "" : doctor.sipNumber);
    setSpecialization(doctor.specialization);
    setPracticeDays(doctor.practiceDays);
    setPracticeHours(doctor.practiceHours);
    setRoomName(doctor.roomName);
    setIsAvailable(doctor.isAvailable);
    setBio(doctor.bio);
  }, [doctor]);

  const handleSubmit = async (e: FormEvent) => {
    e.preventDefault();
    if (!doctor) return;
    setSaving(true);
    try {
      const res = await fetch(`${baseUrl}/${doctor.id}`, {
        method: "PATCH",
        headers: { "Content-Type": "application/json", Accept: "application/json", "X-CSRF-TOKEN": getCsrfToken() },
        body: JSON.stringify({
          title: title.trim() || null,
          sip_number: sipNumber.trim() || null,
          specialization: specialization.trim(),
          practice_days: practiceDays.trim(),
          practice_hours: practiceHours.trim(),
          room_name: roomName.trim(),
          is_available: isAvailable,
          bio: bio.trim() || null,
        }),
      });
      const body = await res.json();
      if (!res.ok) throw new Error(String(body?.message || "Gagal memperbarui jadwal dokter."));
      onSaved(body.dashboard as DoctorBootstrapData, String(body.message || "Jadwal diperbarui."));
      onClose();
    } catch (e2) {
      toast(e2 instanceof Error ? e2.message : "Gagal menyimpan jadwal.");
    } finally {
      setSaving(false);
    }
  };

  return (
    <Sheet
      open={!!doctor}
      onClose={onClose}
      title={doctor ? `Jadwal · ${doctor.name}` : "Atur Jadwal"}
      footer={
        doctor && (
          <>
            <button type="button" className="cb-btn cb-btn-ghost" onClick={onClose} disabled={saving}>Batal</button>
            <button type="submit" form="doctor-schedule-form" className="cb-btn cb-btn-primary" disabled={saving}>{saving ? "Menyimpan..." : "Simpan Jadwal"}</button>
          </>
        )
      }
    >
      {doctor && (
        <form id="doctor-schedule-form" onSubmit={handleSubmit} className="grid gap-3.5">
          <div className="grid grid-cols-2 gap-3">
            <label className="grid gap-1">
              <span className="cb-muted text-xs font-semibold">Jabatan / Gelar</span>
              <input id="sched-title" name="title" className="cb-input" value={title} onChange={(e) => setTitle(e.target.value)} maxLength={80} />
            </label>
            <label className="grid gap-1">
              <span className="cb-muted text-xs font-semibold">Nomor SIP</span>
              <input id="sched-sip" name="sip_number" className="cb-input" value={sipNumber} onChange={(e) => setSipNumber(e.target.value)} maxLength={80} />
            </label>
          </div>
          <label className="grid gap-1">
            <span className="cb-muted text-xs font-semibold">Spesialisasi</span>
            <input id="sched-spec" name="specialization" className="cb-input" value={specialization} onChange={(e) => setSpecialization(e.target.value)} maxLength={120} required />
          </label>
          <div className="grid grid-cols-2 gap-3">
            <label className="grid gap-1">
              <span className="cb-muted text-xs font-semibold">Hari Praktik</span>
              <input id="sched-days" name="practice_days" className="cb-input" value={practiceDays} onChange={(e) => setPracticeDays(e.target.value)} maxLength={120} required />
            </label>
            <label className="grid gap-1">
              <span className="cb-muted text-xs font-semibold">Jam Praktik</span>
              <input id="sched-hours" name="practice_hours" className="cb-input" value={practiceHours} onChange={(e) => setPracticeHours(e.target.value)} maxLength={80} required />
            </label>
          </div>
          <div className="grid grid-cols-2 gap-3">
            <label className="grid gap-1">
              <span className="cb-muted text-xs font-semibold">Ruang Praktik Klinik (Tunggal)</span>
              <input id="sched-room" name="room_name" className="cb-input opacity-75" value={roomName} readOnly />
            </label>
            <label className="grid gap-1">
              <span className="cb-muted text-xs font-semibold">Status Siaga</span>
              <select id="sched-available" name="is_available" className="cb-input" value={isAvailable ? "1" : "0"} onChange={(e) => setIsAvailable(e.target.value === "1")}>
                <option value="1">Siaga Praktik</option>
                <option value="0">Sedang Istirahat</option>
              </select>
            </label>
          </div>
          <label className="grid gap-1">
            <span className="cb-muted text-xs font-semibold">Profil Singkat</span>
            <textarea id="sched-bio" name="bio" rows={3} className="cb-textarea" value={bio} onChange={(e) => setBio(e.target.value)} maxLength={1000} />
          </label>
        </form>
      )}
    </Sheet>
  );
}

function PracticeScheduleSlotSheet({
  open,
  slot,
  doctors,
  clinicRoomName,
  currentUserId,
  canEditAllSchedules,
  storeUrl,
  baseUrl,
  onClose,
  onSaved,
  toast,
}: {
  open: boolean;
  slot: PracticeScheduleSlot | null;
  doctors: DoctorDirectoryEntry[];
  clinicRoomName: string;
  currentUserId: number;
  canEditAllSchedules: boolean;
  storeUrl: string;
  baseUrl: string;
  onClose: () => void;
  onSaved: (dashboard: DoctorBootstrapData, msg: string) => void;
  toast: (t: string) => void;
}) {
  const [doctorId, setDoctorId] = useState<number>(currentUserId);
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
      setDoctorId(canEditAllSchedules && doctors[0] ? doctors[0].id : currentUserId);
      setDayOfWeek(1);
      setStartTime("08:00");
      setEndTime("13:00");
      setQuota(8);
      setIsActive(true);
      setNotes("");
    }
  }, [open, slot, canEditAllSchedules, doctors, currentUserId]);

  const handleSubmit = async (e: FormEvent) => {
    e.preventDefault();
    setErr(null);
    setSaving(true);
    try {
      const targetUrl = slot ? `${baseUrl}/${slot.id}` : storeUrl;
      const res = await fetch(targetUrl, {
        method: slot ? "PATCH" : "POST",
        headers: { "Content-Type": "application/json", Accept: "application/json", "X-CSRF-TOKEN": getCsrfToken() },
        body: JSON.stringify({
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
      onSaved(body.dashboard as DoctorBootstrapData, String(body.message || "Slot jadwal tersimpan."));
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
      title={slot ? `Ubah Slot · ${slot.dayLabel}` : "Tambah Slot Jadwal Praktik"}
      footer={
        <>
          <button type="button" className="cb-btn cb-btn-ghost" onClick={onClose} disabled={saving}>Batal</button>
          <button type="submit" form="doctor-slot-form" className="cb-btn cb-btn-primary" disabled={saving}>
            {saving ? "Menyimpan..." : "Simpan Slot"}
          </button>
        </>
      }
    >
      <form id="doctor-slot-form" onSubmit={handleSubmit} className="grid gap-3.5">
        {err && <div role="alert" className="rounded-2xl px-3.5 py-2.5 text-xs font-semibold" style={{ background: "var(--cb-down-soft)", color: "var(--cb-down)" }}>{err}</div>}

        <div className="cb-well rounded-2xl px-3.5 py-2.5 text-xs">
          <span className="cb-faint block">Lokasi Pemeriksaan</span>
          <strong className="text-[var(--cb-primary-ink)]">{clinicRoomName} (Ruang Tunggal)</strong>
        </div>

        {canEditAllSchedules && (
          <label className="grid gap-1">
            <span className="cb-muted text-xs font-semibold">Dokter Hewan</span>
            <select className="cb-input" value={doctorId} onChange={(e) => setDoctorId(Number(e.target.value))}>
              {doctors.map((d) => <option key={d.id} value={d.id}>{d.name}</option>)}
            </select>
          </label>
        )}

        <div className="grid grid-cols-2 gap-3">
          <label className="grid gap-1">
            <span className="cb-muted text-xs font-semibold">Hari Praktik</span>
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
          Slot aktif untuk reservasi (divalidasi anti-bentrok)
        </label>

        <label className="grid gap-1">
          <span className="cb-muted text-xs font-semibold">Catatan Sesi (Opsional)</span>
          <input type="text" maxLength={160} placeholder="Misal: Poli Pagi & Vaksinasi" className="cb-input" value={notes} onChange={(e) => setNotes(e.target.value)} />
        </label>
      </form>
    </Sheet>
  );
}

/* =========================================================================
   Medical Records & Prescriptions View + Form Sheet (Dokter Only · KF-14)
   ========================================================================= */
function RecordsView({
  records,
  reservations,
  canRecordMedicalNotes,
  onNewRecord,
}: {
  records: MedicalRecordEntry[];
  reservations: DoctorReservationItem[];
  canRecordMedicalNotes: boolean;
  onNewRecord: (prefill?: { petId?: number; reservationId?: number; complaint?: string }) => void;
}) {
  const [q, setQ] = useState("");

  if (!canRecordMedicalNotes) {
    return (
      <div className="cb-pane p-8 text-center text-sm">
        <b>Akses Dibatasi</b>
        <p className="cb-muted mt-1 text-xs">Pencatatan rekam medis &amp; resep obat hanya dapat dilakukan oleh Dokter Hewan.</p>
      </div>
    );
  }

  const pendingCheckins = reservations.filter((r) => r.status === "checked_in" || r.status === "confirmed" || r.status === "in_progress");
  const shown = records.filter((r) => {
    const query = q.trim().toLowerCase();
    return !query || `${r.recordCode} ${r.petName} ${r.ownerName} ${r.diagnosis}`.toLowerCase().includes(query);
  });

  return (
    <div className="grid gap-5 pb-2">
      <div className="cb-pane flex flex-wrap items-center justify-between gap-3 p-4 sm:px-5">
        <label className="relative min-w-[210px] flex-1 max-w-sm">
          <span className="sr-only">Cari rekam medis</span>
          <Search size={16} className="cb-faint pointer-events-none absolute left-3 top-1/2 -translate-y-1/2" aria-hidden="true" />
          <input type="search" className="cb-input cb-input-pill cb-input-search" placeholder="Cari pasien, diagnosis, kode rekam medis..." value={q} onChange={(e) => setQ(e.target.value)} />
        </label>
        <button type="button" onClick={() => onNewRecord()} className="cb-btn cb-btn-primary">
          <Plus size={16} aria-hidden="true" />
          Catat Rekam Medis &amp; Resep
        </button>
      </div>

      {pendingCheckins.length > 0 && (
        <section className="cb-pane grid gap-3 p-5" aria-label="Reservasi siap diperiksa">
          <h2 className="text-[15px] font-bold">Reservasi Siap Pemeriksaan Klinik</h2>
          <div className="grid grid-cols-1 gap-2.5 sm:grid-cols-2 lg:grid-cols-3">
            {pendingCheckins.slice(0, 6).map((r) => (
              <div key={r.id} className="flex items-center justify-between gap-3 rounded-2xl bg-[var(--cb-glass-2)] p-3.5 shadow-[inset_0_0_0_1px_var(--cb-line)]">
                <div className="flex min-w-0 items-center gap-2.5">
                  {r.petAvatarUrl && (
                    <img
                      src={r.petAvatarUrl}
                      alt={r.petName}
                      className="h-10 w-10 shrink-0 rounded-full object-cover ring-1 ring-[var(--cb-line)]"
                      loading="lazy"
                    />
                  )}
                  <div className="min-w-0 text-xs">
                    <div className="font-bold text-[var(--cb-primary-ink)]">{r.reservationCode} · {r.statusLabel}</div>
                    <div className="font-semibold truncate">{r.petName} ({r.petSpecies}) — {r.customerName}</div>
                    <small className="cb-faint">{r.scheduledAtLabel}</small>
                  </div>
                </div>
                <button
                  type="button"
                  onClick={() => onNewRecord({ petId: r.petId, reservationId: r.id, complaint: r.complaintSummary ?? "" })}
                  className="cb-btn cb-btn-primary cb-btn-sm shrink-0"
                >
                  Periksa
                </button>
              </div>
            ))}
          </div>
        </section>
      )}

      <div className="grid grid-cols-1 gap-3.5 md:grid-cols-2">
        {shown.length === 0 ? (
          <div className="cb-pane cb-faint md:col-span-2 px-5 py-10 text-center text-sm">
            Belum ada rekam medis tercatat.
          </div>
        ) : (
          shown.map((rec) => (
            <article key={rec.id} className="cb-pane flex flex-col justify-between gap-3 p-5">
              <div className="space-y-2">
                <div className="flex items-center justify-between gap-2 text-xs">
                  <span className="font-bold text-[var(--cb-primary-ink)]">{rec.recordCode}</span>
                  <span className="cb-well rounded-full px-2.5 py-0.5 text-[11px] font-semibold">
                    {rec.prescriptions.length} item resep
                  </span>
                </div>
                <div className="flex items-center gap-2.5">
                  {rec.petAvatarUrl && (
                    <img
                      src={rec.petAvatarUrl}
                      alt={rec.petName}
                      className="h-10 w-10 shrink-0 rounded-full object-cover ring-1 ring-[var(--cb-line)]"
                      loading="lazy"
                    />
                  )}
                  <h3 className="text-[15px] font-bold">{rec.petName} ({rec.petSpecies}) · Pemilik: {rec.ownerName}</h3>
                </div>
                <div className="cb-well rounded-xl p-3 text-xs space-y-1">
                  <div><b>Pemeriksaan:</b> {rec.examinationNotes}</div>
                  <div><b>Diagnosis:</b> {rec.diagnosis}</div>
                  <div><b>Tindakan:</b> {rec.treatmentAction}</div>
                </div>
                {rec.prescriptions.length > 0 && (
                  <div className="space-y-1 text-xs">
                    <span className="cb-faint font-semibold">Resep Obat:</span>
                    {rec.prescriptions.map((rx) => (
                      <div key={rx.id} className="rounded-lg bg-[var(--cb-primary-soft)] px-2.5 py-1 text-[11px] font-medium text-[var(--cb-primary-ink)]">
                        {rx.medicineName} — {rx.dosage} {rx.frequency ? `(${rx.frequency})` : ""}
                      </div>
                    ))}
                  </div>
                )}
              </div>
              <small className="cb-faint border-t border-[var(--cb-line)] pt-2 text-[11px]">
                Dicatat oleh {rec.doctorName} · {rec.recordedAtLabel}
              </small>
            </article>
          ))
        )}
      </div>
    </div>
  );
}

function MedicalRecordFormSheet({
  open,
  prefill,
  pets,
  reservations,
  storeUrl,
  onClose,
  onSaved,
  toast,
}: {
  open: boolean;
  prefill: { petId?: number; reservationId?: number; complaint?: string } | null;
  pets: DoctorPetOption[];
  reservations: DoctorReservationItem[];
  storeUrl: string | null;
  onClose: () => void;
  onSaved: (dashboard: DoctorBootstrapData, msg: string) => void;
  toast: (t: string) => void;
}) {
  const [petId, setPetId] = useState<string>("");
  const [reservationId, setReservationId] = useState<string>("");
  const [examinationNotes, setExaminationNotes] = useState("");
  const [diagnosis, setDiagnosis] = useState("");
  const [treatmentAction, setTreatmentAction] = useState("");
  const [weightKg, setWeightKg] = useState("");
  const [temperatureC, setTemperatureC] = useState("");
  const [rxList, setRxList] = useState<{ medicine_name: string; dosage: string; frequency: string; duration: string; instructions: string }[]>([]);
  const [saving, setSaving] = useState(false);
  const [err, setErr] = useState<string | null>(null);

  useEffect(() => {
    if (!open) return;
    setErr(null);
    setPetId(prefill?.petId ? String(prefill.petId) : (pets[0] ? String(pets[0].id) : ""));
    setReservationId(prefill?.reservationId ? String(prefill.reservationId) : "");
    setExaminationNotes(prefill?.complaint ?? "");
    setDiagnosis("");
    setTreatmentAction("");
    setWeightKg("");
    setTemperatureC("");
    setRxList([{ medicine_name: "", dosage: "", frequency: "", duration: "", instructions: "" }]);
  }, [open, prefill, pets]);

  const submit = async (e: FormEvent) => {
    e.preventDefault();
    if (!storeUrl) return;
    setErr(null);
    setSaving(true);
    try {
      const cleanedRx = rxList.filter((r) => r.medicine_name.trim() !== "" && r.dosage.trim() !== "");
      const res = await fetch(storeUrl, {
        method: "POST",
        headers: { "Content-Type": "application/json", Accept: "application/json", "X-CSRF-TOKEN": getCsrfToken() },
        body: JSON.stringify({
          pet_id: Number(petId),
          reservation_id: reservationId ? Number(reservationId) : null,
          examination_notes: examinationNotes.trim(),
          diagnosis: diagnosis.trim(),
          treatment_action: treatmentAction.trim(),
          weight_kg: weightKg ? Number(weightKg) : null,
          temperature_c: temperatureC ? Number(temperatureC) : null,
          prescriptions: cleanedRx,
        }),
      });
      const body = await res.json();
      if (!res.ok) {
        const firstErr = body?.errors && typeof body.errors === "object" ? Object.values(body.errors).flat()[0] : null;
        throw new Error(String(firstErr || body?.message || "Gagal menyimpan rekam medis."));
      }
      onSaved(body.dashboard as DoctorBootstrapData, String(body.message || "Rekam medis disimpan."));
      onClose();
    } catch (e2) {
      const msg = e2 instanceof Error ? e2.message : "Gagal menyimpan rekam medis.";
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
      title="Catat Rekam Medis & Resep"
      footer={
        <>
          <button type="button" className="cb-btn cb-btn-ghost" onClick={onClose} disabled={saving}>Batal</button>
          <button type="submit" form="doctor-medical-record-form" className="cb-btn cb-btn-primary" disabled={saving || !petId}>
            {saving ? "Menyimpan..." : "Simpan Rekam Medis"}
          </button>
        </>
      }
    >
      <form id="doctor-medical-record-form" onSubmit={submit} className="grid gap-3.5">
        {err && <div role="alert" className="rounded-2xl px-3.5 py-2.5 text-xs font-semibold" style={{ background: "var(--cb-down-soft)", color: "var(--cb-down)" }}>{err}</div>}

        <label className="grid gap-1">
          <span className="cb-muted text-xs font-semibold">Pasien Hewan</span>
          <select className="cb-input" value={petId} onChange={(e) => setPetId(e.target.value)} required>
            {pets.map((p) => (
              <option key={p.id} value={p.id}>{p.name} ({p.species}) — {p.ownerName}</option>
            ))}
          </select>
        </label>

        <label className="grid gap-1">
          <span className="cb-muted text-xs font-semibold">Tautkan ke Reservasi (Opsional)</span>
          <select className="cb-input" value={reservationId} onChange={(e) => setReservationId(e.target.value)}>
            <option value="">Tanpa tautan reservasi</option>
            {reservations.map((r) => (
              <option key={r.id} value={r.id}>{r.reservationCode} · {r.petName} ({r.statusLabel})</option>
            ))}
          </select>
        </label>

        <div className="grid grid-cols-2 gap-3">
          <label className="grid gap-1">
            <span className="cb-muted text-xs font-semibold">Berat Badan (kg)</span>
            <input type="number" step="0.05" min={0.05} max={120} className="cb-input" value={weightKg} onChange={(e) => setWeightKg(e.target.value)} placeholder="3.8" />
          </label>
          <label className="grid gap-1">
            <span className="cb-muted text-xs font-semibold">Suhu Tubuh (°C)</span>
            <input type="number" step="0.1" min={30} max={45} className="cb-input" value={temperatureC} onChange={(e) => setTemperatureC(e.target.value)} placeholder="38.5" />
          </label>
        </div>

        <label className="grid gap-1">
          <span className="cb-muted text-xs font-semibold">Hasil Pemeriksaan Klinis</span>
          <textarea rows={2} required className="cb-textarea" maxLength={3000} value={examinationNotes} onChange={(e) => setExaminationNotes(e.target.value)} placeholder="Anamnesis, pemeriksaan fisik, mukosa, palpasi..." />
        </label>

        <label className="grid gap-1">
          <span className="cb-muted text-xs font-semibold">Diagnosis</span>
          <textarea rows={2} required className="cb-textarea" maxLength={3000} value={diagnosis} onChange={(e) => setDiagnosis(e.target.value)} placeholder="Diagnosis kerja atau diagnosis pasti..." />
        </label>

        <label className="grid gap-1">
          <span className="cb-muted text-xs font-semibold">Tindakan Medis</span>
          <textarea rows={2} required className="cb-textarea" maxLength={3000} value={treatmentAction} onChange={(e) => setTreatmentAction(e.target.value)} placeholder="Pemberian cairan, pembersihan luka, observasi..." />
        </label>

        <div className="grid gap-2 border-t border-[var(--cb-line)] pt-3">
          <div className="flex items-center justify-between">
            <span className="text-xs font-bold">Resep Obat (Non-Stok Gerai)</span>
            <button
              type="button"
              onClick={() => setRxList((prev) => [...prev, { medicine_name: "", dosage: "", frequency: "", duration: "", instructions: "" }])}
              className="cb-btn cb-btn-sm"
            >
              + Tambah Obat
            </button>
          </div>
          {rxList.map((rx, idx) => (
            <div key={idx} className="cb-well grid gap-2 rounded-2xl p-3">
              <div className="grid grid-cols-2 gap-2">
                <input
                  type="text"
                  placeholder="Nama obat / vitamin"
                  className="cb-input text-xs"
                  value={rx.medicine_name}
                  onChange={(e) => setRxList((prev) => prev.map((it, i) => (i === idx ? { ...it, medicine_name: e.target.value } : it)))}
                />
                <input
                  type="text"
                  placeholder="Dosis (mis. 0.5 ml)"
                  className="cb-input text-xs"
                  value={rx.dosage}
                  onChange={(e) => setRxList((prev) => prev.map((it, i) => (i === idx ? { ...it, dosage: e.target.value } : it)))}
                />
              </div>
              <div className="grid grid-cols-2 gap-2">
                <input
                  type="text"
                  placeholder="Frekuensi (2x sehari)"
                  className="cb-input text-xs"
                  value={rx.frequency}
                  onChange={(e) => setRxList((prev) => prev.map((it, i) => (i === idx ? { ...it, frequency: e.target.value } : it)))}
                />
                <input
                  type="text"
                  placeholder="Durasi (5 hari)"
                  className="cb-input text-xs"
                  value={rx.duration}
                  onChange={(e) => setRxList((prev) => prev.map((it, i) => (i === idx ? { ...it, duration: e.target.value } : it)))}
                />
              </div>
            </div>
          ))}
        </div>
      </form>
    </Sheet>
  );
}

/* =========================================================================
   Settings View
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
          <button key={p.id} type="button" role="radio" aria-checked={on} onClick={() => onChange(p.id)} className={`relative flex items-center gap-2.5 rounded-[14px] p-2 pr-3.5 text-[13px] font-semibold transition ${on ? "bg-[var(--cb-glass-3)] shadow-[inset_0_0_0_1.5px_var(--cb-text)]" : "bg-[var(--cb-glass-2)] shadow-[inset_0_0_0_1px_var(--cb-line-2)] hover:bg-[var(--cb-glass-3)]"}`}>
            <span aria-hidden="true" className="grid h-8 w-8 flex-none grid-cols-2 overflow-hidden rounded-[10px] shadow-[inset_0_0_0_1px_rgba(0,0,0,.08)]">
              {p.sw.map((c) => <i key={c} style={{ background: c }} />)}
            </span>
            {p.label}
            {on && <span aria-hidden="true" className="ml-auto grid h-[18px] w-[18px] place-items-center rounded-full bg-[var(--cb-pill)] text-[var(--cb-on-pill)]"><Check size={11} strokeWidth={3} /></span>}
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
  onSaved,
  toast,
}: {
  theme: CorbelTheme;
  palette: CorbelPalette;
  onTheme: (t: CorbelTheme, el?: HTMLElement | null) => void;
  onPalette: (p: CorbelPalette) => void;
  user: DoctorBootstrapData["user"];
  storeName: string;
  profileUrl: string;
  onSaved: (dashboard: DoctorBootstrapData, msg: string) => void;
  toast: (t: string) => void;
}) {
  const [name, setName] = useState(user.name);
  const [email, setEmail] = useState(user.email);
  const [title, setTitle] = useState(user.profile.title);
  const [sipNumber, setSipNumber] = useState(user.profile.sipNumber);
  const [specialization, setSpecialization] = useState(user.profile.specialization);
  const [practiceDays, setPracticeDays] = useState(user.profile.practiceDays);
  const [practiceHours, setPracticeHours] = useState(user.profile.practiceHours);
  const [roomName, setRoomName] = useState(user.profile.roomName);
  const [isAvailable, setIsAvailable] = useState(user.profile.isAvailable);
  const [bio, setBio] = useState(user.profile.bio);
  const [saving, setSaving] = useState(false);
  const [err, setErr] = useState<string | null>(null);

  useEffect(() => {
    setName(user.name);
    setEmail(user.email);
    setTitle(user.profile.title);
    setSipNumber(user.profile.sipNumber);
    setSpecialization(user.profile.specialization);
    setPracticeDays(user.profile.practiceDays);
    setPracticeHours(user.profile.practiceHours);
    setRoomName(user.profile.roomName);
    setIsAvailable(user.profile.isAvailable);
    setBio(user.profile.bio);
  }, [user]);

  const saveProfile = async (e: FormEvent) => {
    e.preventDefault();
    setErr(null);
    setSaving(true);
    try {
      const res = await fetch(profileUrl, {
        method: "PATCH",
        headers: { "Content-Type": "application/json", Accept: "application/json", "X-CSRF-TOKEN": getCsrfToken() },
        body: JSON.stringify({
          name: name.trim(),
          email: email.trim(),
          title: title.trim() || null,
          sip_number: sipNumber.trim() || null,
          specialization: specialization.trim(),
          practice_days: practiceDays.trim(),
          practice_hours: practiceHours.trim(),
          room_name: roomName.trim(),
          is_available: isAvailable,
          bio: bio.trim() || null,
        }),
      });
      const body = await res.json();
      if (!res.ok) {
        const firstErr = body?.errors && typeof body.errors === "object" ? Object.values(body.errors).flat()[0] : null;
        throw new Error(String(firstErr || body?.message || "Gagal memperbarui profil dokter."));
      }
      onSaved(body.dashboard as DoctorBootstrapData, String(body.message || "Profil dokter tersimpan."));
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
          <h2 className="text-[17px] font-semibold tracking-[-0.01em]">Profil &amp; Jadwal Praktik Dokter</h2>
          <p className="cb-faint mt-0.5 text-[13px]">Identitas medis dan jam layanan poli pada {storeName}.</p>
        </header>

        <div className="flex items-center gap-3.5">
          <Avatar initials={initialsOf(name)} hue={252} size={56} />
          <span className="grid min-w-0">
            <b className="truncate text-[16px] font-semibold">{name || " "}</b>
            <small className="cb-faint text-[12.5px]">{user.roleLabel} · {specialization}</small>
          </span>
        </div>

        {err && <div role="alert" className="rounded-xl px-3 py-2 text-xs font-semibold" style={{ background: "var(--cb-down-soft)", color: "var(--cb-down)" }}>{err}</div>}

        <form onSubmit={saveProfile} className="grid gap-3.5 sm:grid-cols-2">
          <label className="grid gap-1.5">
            <span className="cb-muted text-[12.5px] font-semibold">Nama Lengkap &amp; Gelar</span>
            <input id="doc-profile-name" name="name" autoComplete="name" className="cb-input" value={name} maxLength={255} onChange={(e) => setName(e.target.value)} required />
          </label>
          <label className="grid gap-1.5">
            <span className="cb-muted text-[12.5px] font-semibold">Email Akun</span>
            <input id="doc-profile-email" name="email" autoComplete="email" className="cb-input" type="email" value={email} maxLength={255} onChange={(e) => setEmail(e.target.value)} required />
          </label>
          <label className="grid gap-1.5">
            <span className="cb-muted text-[12.5px] font-semibold">Nomor SIP Dokter Hewan</span>
            <input id="doc-profile-sip" name="sip_number" autoComplete="off" className="cb-input" value={sipNumber} maxLength={80} onChange={(e) => setSipNumber(e.target.value)} />
          </label>
          <label className="grid gap-1.5">
            <span className="cb-muted text-[12.5px] font-semibold">Spesialisasi</span>
            <input id="doc-profile-spec" name="specialization" autoComplete="off" className="cb-input" value={specialization} maxLength={120} onChange={(e) => setSpecialization(e.target.value)} required />
          </label>
          <label className="grid gap-1.5">
            <span className="cb-muted text-[12.5px] font-semibold">Hari Praktik</span>
            <input id="doc-profile-days" name="practice_days" autoComplete="off" className="cb-input" value={practiceDays} maxLength={120} onChange={(e) => setPracticeDays(e.target.value)} required />
          </label>
          <label className="grid gap-1.5">
            <span className="cb-muted text-[12.5px] font-semibold">Jam Praktik</span>
            <input id="doc-profile-hours" name="practice_hours" autoComplete="off" className="cb-input" value={practiceHours} maxLength={80} onChange={(e) => setPracticeHours(e.target.value)} required />
          </label>
          <label className="grid gap-1.5">
            <span className="cb-muted text-[12.5px] font-semibold">Ruang Praktik Klinik (Tunggal)</span>
            <input id="doc-profile-room" name="room_name" autoComplete="off" className="cb-input opacity-75" value={roomName} readOnly />
          </label>
          <label className="grid gap-1.5">
            <span className="cb-muted text-[12.5px] font-semibold">Status Kehadiran</span>
            <select id="doc-profile-available" name="is_available" className="cb-input" value={isAvailable ? "1" : "0"} onChange={(e) => setIsAvailable(e.target.value === "1")}>
              <option value="1">Siaga Praktik</option>
              <option value="0">Sedang Istirahat</option>
            </select>
          </label>
          <label className="grid gap-1.5 sm:col-span-2">
            <span className="cb-muted text-[12.5px] font-semibold">Catatan Profil / Keahlian Singkat</span>
            <textarea id="doc-profile-bio" name="bio" rows={2} className="cb-textarea" value={bio} maxLength={1000} onChange={(e) => setBio(e.target.value)} />
          </label>
          <div className="flex items-end justify-end sm:col-span-2">
            <button type="submit" disabled={saving} className="cb-btn cb-btn-primary cb-btn-sm">
              {saving ? "Menyimpan..." : "Simpan Profil & Jadwal"}
            </button>
          </div>
        </form>
      </section>

      <section className="cb-pane grid gap-[18px] p-4 sm:px-[22px] sm:py-5">
        <header>
          <h2 className="text-[17px] font-semibold tracking-[-0.01em]">Tampilan Antarmuka</h2>
          <p className="cb-faint mt-0.5 text-[13px]">Tema &amp; palet warna diselaraskan dengan workspace BCR Petcare.</p>
        </header>
        <div className="flex flex-wrap items-center justify-between gap-4">
          <span className="grid gap-px">
            <b className="font-semibold">Tema</b>
            <small className="cb-faint text-[12.5px]">Mode gelap nyaman untuk shift jaga malam.</small>
          </span>
          <Segmented<CorbelTheme> items={[{ id: "light", label: "Terang" }, { id: "dark", label: "Gelap" }]} value={theme} label="Tema" onChange={(t) => onTheme(t, document.activeElement instanceof HTMLElement ? document.activeElement : null)} />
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
   Main Shell: DoctorWorkspace
   ========================================================================= */
const TABS: TabId[] = ["dashboard", "queue", "screenings", "doctors", "records"];

export default function DoctorWorkspace({ initialData }: { initialData: DoctorBootstrapData }) {
  const reduce = useReducedMotion();
  const rootRef = useRef<HTMLDivElement>(null);
  const mainRef = useRef<HTMLElement>(null);

  const [data, setData] = useState<DoctorBootstrapData>(initialData);
  const [view, setView] = useState<View>(initialData.initialTab ?? "dashboard");
  const [activeConsultation, setActiveConsultation] = useState<DoctorConsultationItem | null>(null);
  const [newCaseOpen, setNewCaseOpen] = useState(false);
  const [newCasePrefill, setNewCasePrefill] = useState<Partial<{ customerId: number; customerName: string; urgency: string; complaint: string; visitType: string }> | null>(null);
  const [activeThread, setActiveThread] = useState<AiScreeningThread | null>(null);
  const [editingDoctor, setEditingDoctor] = useState<DoctorDirectoryEntry | null>(null);
  const [slotModalOpen, setSlotModalOpen] = useState(false);
  const [editingSlot, setEditingSlot] = useState<PracticeScheduleSlot | null>(null);
  const [recordModalOpen, setRecordModalOpen] = useState(false);
  const [recordPrefill, setRecordPrefill] = useState<{ petId?: number; reservationId?: number; complaint?: string } | null>(null);
  const [bell, setBell] = useState(false);
  const [unread, setUnread] = useState<Set<string>>(() => new Set(initialData.notices.map((n) => n.id)));
  const [toasts, setToasts] = useState<{ id: number; text: string }[]>([]);
  const [refreshing, setRefreshing] = useState(false);

  const [theme, setTheme] = useState<CorbelTheme>(() => {
    try {
      return window.localStorage.getItem("catcare_admin_theme") === "dark" ? "dark" : "light";
    } catch {
      return "light";
    }
  });

  const [palette, setPalette] = useState<CorbelPalette>(() => {
    try {
      const saved = window.localStorage.getItem("catcare_admin_palette");
      return saved === "pastel" || saved === "mono" || saved === "ocean" || saved === "sage" || saved === "catcare" ? saved : "catcare";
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
      const next = (await res.json()) as DoctorBootstrapData;
      setData(next);
      toast("Data panel dokter diperbarui");
    } catch {
      toast("Gagal menyegarkan data dari server");
    } finally {
      setRefreshing(false);
    }
  }, [data.urls.data, toast]);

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
    doc.startViewTransition(flip).ready.then(() => {
      document.documentElement.animate({ clipPath: [`circle(0px at ${x}px ${y}px)`, `circle(${end}px at ${x}px ${y}px)`] }, { duration: 550, easing: "cubic-bezier(.65,0,.35,1)", pseudoElement: "::view-transition-new(root)" });
    }).catch(() => {});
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
      await fetch(data.urls.logout, { method: "POST", headers: { "X-CSRF-TOKEN": getCsrfToken() } });
    } finally {
      window.location.href = data.urls.home;
    }
  };

  const openEscalateFromScreening = (thread: AiScreeningThread) => {
    setActiveThread(null);
    setNewCasePrefill({
      customerId: thread.customerId,
      customerName: thread.customerName,
      urgency: thread.latestUrgency === "UMUM" ? "PANTAU" : thread.latestUrgency,
      visitType: "Skrining AI",
      complaint: thread.latestComplaint || thread.latestComplaintSnippet,
    });
    setNewCaseOpen(true);
  };

  const visibleTabs = useMemo(
    () => (data.user.canRecordMedicalNotes ? TABS : TABS.filter((t) => t !== "records")),
    [data.user.canRecordMedicalNotes],
  );

  const pages: Record<View, { id: View; label: string; icon: LucideIcon }> = {
    dashboard: { id: "dashboard", label: "Ringkasan", icon: LayoutGrid },
    queue: { id: "queue", label: "Antrian Pasien", icon: ClipboardList },
    screenings: { id: "screenings", label: "Skrining AI", icon: Sparkles },
    doctors: { id: "doctors", label: "Jadwal & Tim", icon: Calendar },
    records: { id: "records", label: "Rekam Medis", icon: FileText },
    settings: { id: "settings", label: "Pengaturan", icon: Settings },
  };

  const tabItems: PillItem<TabId>[] = visibleTabs.map((id) => ({
    id,
    label: pages[id].label,
    count:
      id === "queue"
        ? data.analytics.waitingCount
        : id === "screenings"
          ? data.analytics.highPriorityScreeningsCount
          : id === "records"
            ? data.medicalRecords?.length
            : undefined,
  }));

  const unreadN = unread.size;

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
          {/* Dock kiri (lg+) & dock bawah (mobile 8 ikon) */}
          <div className="fixed inset-x-0 bottom-[max(12px,env(safe-area-inset-bottom))] z-40 flex justify-center lg:absolute lg:inset-x-auto lg:bottom-0 lg:left-5 lg:top-0 lg:items-center">
            <motion.nav aria-label="Navigasi samping dokter" data-cb-bell="" className="relative flex gap-0.5 rounded-full bg-[var(--cb-dock)] p-1.5 text-[var(--cb-on-dock)] shadow-[0_20px_40px_-18px_rgba(24,20,60,.5)] sm:gap-1 lg:flex-col lg:p-2 [.cb[data-theme=dark]_&]:shadow-[inset_0_0_0_1px_var(--cb-line),0_20px_40px_-18px_rgba(0,0,0,.6)]" initial={{ opacity: 0, scale: 0.9 }} animate={{ opacity: 1, scale: 1 }} transition={{ duration: 0.6, ease: EXPO }}>
              <button type="button" onClick={() => go("dashboard")} aria-current={view === "dashboard" ? "page" : undefined} aria-label="Ringkasan" className="cb-dock-btn cb-dock-mob lg:hidden">
                <LayoutGrid size={18} aria-hidden="true" />
              </button>
              <button type="button" onClick={() => go("queue")} aria-current={view === "queue" ? "page" : undefined} aria-label="Antrian Pasien" className="cb-dock-btn cb-dock-mob lg:hidden">
                <ClipboardList size={18} aria-hidden="true" />
              </button>
              <button type="button" onClick={() => go("screenings")} aria-current={view === "screenings" ? "page" : undefined} aria-label="Skrining AI" className="cb-dock-btn cb-dock-mob lg:hidden">
                <Sparkles size={18} aria-hidden="true" />
              </button>
              <button type="button" onClick={() => go("doctors")} aria-current={view === "doctors" ? "page" : undefined} aria-label="Jadwal & Tim" className="cb-dock-btn cb-dock-mob lg:hidden">
                <Calendar size={18} aria-hidden="true" />
              </button>
              {data.user.canRecordMedicalNotes && (
                <button type="button" onClick={() => go("records")} aria-current={view === "records" ? "page" : undefined} aria-label="Rekam Medis" className="cb-dock-btn cb-dock-mob lg:hidden">
                  <FileText size={18} aria-hidden="true" />
                </button>
              )}

              <span className="mx-0.5 my-2.5 w-px bg-white/15 sm:mx-1 lg:hidden" aria-hidden="true" />

              <a href={data.urls.home} aria-label="Halaman Depan" className="cb-dock-btn cb-dock-lg max-lg:hidden">
                <Home size={18} aria-hidden="true" />
                <span className="cb-tipr">Halaman Depan</span>
              </a>

              {data.urls.adminPanel && (
                <a href={data.urls.adminPanel} aria-label="Panel Admin" className="cb-dock-btn cb-dock-lg max-lg:hidden">
                  <LayoutDashboard size={18} aria-hidden="true" />
                  <span className="cb-tipr">Panel Admin</span>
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

              <button type="button" onClick={(e) => setThemeTo(theme === "dark" ? "light" : "dark", e.currentTarget)} aria-label={theme === "dark" ? "Tema terang" : "Tema gelap"} className="cb-dock-btn">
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
                    <motion.div role="dialog" aria-label="Notifikasi dokter" className="cb-float overflow-hidden rounded-[22px] text-[var(--cb-text)]" initial={{ opacity: 0, scale: 0.95, y: 8 }} animate={{ opacity: 1, scale: 1, y: 0 }} exit={{ opacity: 0, scale: 0.97, y: 4, transition: { duration: 0.15 } }} transition={{ duration: 0.35, ease: BACK }}>
                      <div className="flex items-center justify-between border-b border-[var(--cb-line)] px-4 py-3.5">
                        <b className="text-sm font-bold">Peringatan Triase Dokter</b>
                        <button type="button" className="text-[12.5px] font-semibold text-[var(--cb-primary-ink)] hover:underline" onClick={() => setUnread(new Set())}>Tandai dibaca</button>
                      </div>
                      <ul className="m-0 list-none p-0">
                        {data.notices.length === 0 ? (
                          <li className="cb-faint px-4 py-6 text-center text-xs">Tidak ada peringatan triase aktif.</li>
                        ) : (
                          data.notices.map((n) => {
                            const on = unread.has(n.id);
                            const Icon = n.kind === "urgent" ? TriangleAlert : n.kind === "screening" ? Sparkles : Stethoscope;
                            return (
                              <li key={n.id} className={`flex gap-[11px] border-b border-[var(--cb-line)] px-4 py-3 last:border-b-0 ${on ? "bg-[color-mix(in_srgb,var(--cb-primary-soft)_55%,transparent)]" : ""}`}>
                                <span className="cb-well grid h-8 w-8 flex-none place-items-center rounded-full text-[var(--cb-primary)]">
                                  <Icon size={16} aria-hidden="true" />
                                </span>
                                <span className="min-w-0">
                                  <p className="text-[13.5px]">{n.text}</p>
                                  <small className="cb-faint text-xs">{relTime(n.ago)}{on ? " · baru" : ""}</small>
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
          <motion.header className="grid grid-cols-[minmax(0,1fr)_auto] items-center gap-3.5 px-4 pb-3 pt-4 sm:px-6 lg:grid-cols-[auto_1fr_auto] lg:gap-5 lg:pb-5 lg:pl-[104px] lg:pr-7 lg:pt-[22px]" initial={{ opacity: 0, y: -10 }} animate={{ opacity: 1, y: 0 }} transition={{ duration: 0.6, ease: EXPO }}>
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
              <PillTabs<TabId> label="Menu Dokter" value={TABS.includes(view as TabId) ? (view as TabId) : null} onSelect={(v) => go(v)} items={tabItems} />
            </div>

            <div className="flex items-center gap-2.5 justify-self-end">
              {data.urls.adminPanel && (
                <a href={data.urls.adminPanel} className="cb-btn cb-btn-sm cb-btn-sm-up max-sm:hidden">
                  <Package size={14} aria-hidden="true" />
                  Panel Admin
                </a>
              )}
              <a href={data.urls.chat} className="cb-btn cb-btn-sm cb-btn-sm-up max-sm:hidden">
                <MessageSquare size={14} aria-hidden="true" />
                Konsultasi AI
              </a>
              <span className="rounded-full bg-[var(--cb-primary-soft)] px-3 py-1 text-xs font-semibold text-[var(--cb-primary-ink)] max-sm:hidden">
                {data.user.roleLabel}
              </span>
              <button type="button" onClick={() => go("settings")} title={`${data.user.name} (${data.user.roleLabel})`} className="grid h-11 w-11 place-items-center rounded-full bg-[var(--cb-glass-2)] p-0.5 shadow-[inset_0_0_0_1px_var(--cb-rim)]">
                <Avatar initials={initialsOf(data.user.name)} hue={252} size={38} />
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
                <Odometer value={data.analytics.waitingCount} />
                <span className="font-medium max-md:hidden">pasien menunggu</span>
              </div>
            </div>

            {!data.migrationReady && (
              <div role="status" className="mb-4 flex items-center gap-3 rounded-2xl px-4 py-3 text-xs font-semibold" style={{ background: "var(--cb-warn-soft)", color: "var(--cb-warn)" }}>
                <TriangleAlert size={16} className="flex-none" aria-hidden="true" />
                <span>Mode pratinjau aktif — jalankan <code>php artisan migrate --seed</code> agar tabel jadwal dokter, antrian pasien, dan resep tersimpan di database lokal.</span>
              </div>
            )}

            <AnimatePresence mode="wait" initial={false}>
              <motion.div key={view} exit={{ opacity: 0, y: -8, transition: { duration: 0.18 } }}>
                {view === "dashboard" && (
                  <DashboardView
                    analytics={data.analytics}
                    canRecordMedicalNotes={data.user.canRecordMedicalNotes}
                    onGo={go}
                    onNewCase={() => {
                      setNewCasePrefill(null);
                      setNewCaseOpen(true);
                    }}
                    onRefresh={refreshData}
                    refreshing={refreshing}
                  />
                )}
                {view === "queue" && (
                  <QueueView
                    consultations={data.consultations}
                    analytics={data.analytics}
                    canRecordMedicalNotes={data.user.canRecordMedicalNotes}
                    onOpen={setActiveConsultation}
                    onNewCase={() => {
                      setNewCasePrefill(null);
                      setNewCaseOpen(true);
                    }}
                  />
                )}
                {view === "screenings" && (
                  <ScreeningsView
                    screenings={data.screenings}
                    canRecordMedicalNotes={data.user.canRecordMedicalNotes}
                    onOpenThread={setActiveThread}
                    onEscalate={openEscalateFromScreening}
                  />
                )}
                {view === "doctors" && (
                  <DoctorsView
                    doctors={data.doctors}
                    practiceSchedules={data.practiceSchedules ?? []}
                    clinicRoomName={data.clinicRoomName ?? "Ruang Pemeriksaan Klinik"}
                    products={data.products}
                    currentUserId={data.user.id}
                    canEditAllSchedules={data.user.canEditAllSchedules}
                    schedulesBaseUrl={data.urls.schedulesBase}
                    practiceSchedulesBaseUrl={data.urls.practiceSchedulesBase}
                    onEditDoctor={setEditingDoctor}
                    onOpenSlotModal={(slot) => {
                      setEditingSlot(slot);
                      setSlotModalOpen(true);
                    }}
                    onUpdated={(nextDash, msg) => {
                      setData(nextDash);
                      toast(msg);
                    }}
                    toast={toast}
                  />
                )}
                {view === "records" && (
                  <RecordsView
                    records={data.medicalRecords ?? []}
                    reservations={data.reservations ?? []}
                    canRecordMedicalNotes={data.user.canRecordMedicalNotes}
                    onNewRecord={(prefill) => {
                      setRecordPrefill(prefill ?? null);
                      setRecordModalOpen(true);
                    }}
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
                    onSaved={(nextDash, msg) => {
                      setData(nextDash);
                      toast(msg);
                    }}
                    toast={toast}
                  />
                )}
              </motion.div>
            </AnimatePresence>
          </main>
        </div>

        <ConsultationSheet
          consultation={activeConsultation}
          doctors={data.doctors}
          products={data.products}
          statuses={data.statuses}
          urgencies={data.urgencies}
          baseUrl={data.urls.consultationsBase}
          canRecordMedicalNotes={data.user.canRecordMedicalNotes}
          onClose={() => setActiveConsultation(null)}
          onUpdated={(updated, nextDash, msg) => {
            setData(nextDash);
            setActiveConsultation(updated);
            toast(msg);
          }}
          toast={toast}
        />

        <NewConsultationSheet
          open={newCaseOpen && data.user.canRecordMedicalNotes}
          prefill={newCasePrefill}
          petTypes={data.petTypes}
          urgencies={data.urgencies}
          visitTypes={data.visitTypes}
          products={data.products}
          storeUrl={data.urls.consultationsStore}
          onClose={() => setNewCaseOpen(false)}
          onCreated={(created, nextDash, msg) => {
            setData(nextDash);
            setActiveConsultation(created);
            go("queue");
            toast(msg);
          }}
          toast={toast}
        />

        <ScreeningThreadSheet
          thread={activeThread}
          canRecordMedicalNotes={data.user.canRecordMedicalNotes}
          onClose={() => setActiveThread(null)}
          onEscalate={openEscalateFromScreening}
        />

        <ScheduleEditSheet
          doctor={editingDoctor}
          baseUrl={data.urls.schedulesBase}
          onClose={() => setEditingDoctor(null)}
          onSaved={(nextDash, msg) => {
            setData(nextDash);
            toast(msg);
          }}
          toast={toast}
        />

        <PracticeScheduleSlotSheet
          open={slotModalOpen}
          slot={editingSlot}
          doctors={data.doctors}
          clinicRoomName={data.clinicRoomName ?? "Ruang Pemeriksaan Klinik"}
          currentUserId={data.user.id}
          canEditAllSchedules={data.user.canEditAllSchedules}
          storeUrl={data.urls.practiceSchedulesStore}
          baseUrl={data.urls.practiceSchedulesBase}
          onClose={() => {
            setSlotModalOpen(false);
            setEditingSlot(null);
          }}
          onSaved={(nextDash, msg) => {
            setData(nextDash);
            toast(msg);
          }}
          toast={toast}
        />

        {data.user.canRecordMedicalNotes && (
          <MedicalRecordFormSheet
            open={recordModalOpen}
            prefill={recordPrefill}
            pets={data.pets ?? []}
            reservations={data.reservations ?? []}
            storeUrl={data.urls.medicalRecordsStore}
            onClose={() => {
              setRecordModalOpen(false);
              setRecordPrefill(null);
            }}
            onSaved={(nextDash, msg) => {
              setData(nextDash);
              toast(msg);
            }}
            toast={toast}
          />
        )}

        {/* Toasts */}
        <div className="pointer-events-none fixed inset-x-3 bottom-[92px] z-[90] grid justify-items-center gap-2 lg:bottom-[18px]" role="status" aria-live="polite">
          <AnimatePresence>
            {toasts.map((t) => (
              <motion.div key={t.id} layout className="pointer-events-auto flex max-w-[min(420px,calc(100vw-36px))] items-center gap-2.5 rounded-full bg-[var(--cb-pill)] py-2.5 pl-2.5 pr-4 text-[13.5px] font-semibold text-[var(--cb-on-pill)] shadow-[var(--cb-shadow-pop)]" initial={{ opacity: 0, y: 16, scale: 0.96 }} animate={{ opacity: 1, y: 0, scale: 1 }} exit={{ opacity: 0, y: 8, scale: 0.98, transition: { duration: 0.2 } }} transition={{ duration: 0.4, ease: BACK }}>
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
