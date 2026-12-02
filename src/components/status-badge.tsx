import { STATUS_LABELS, type BookingStatus } from "@/lib/booking";

const STYLES: Record<BookingStatus, [badge: string, dot: string]> = {
  pending: ["bg-amber-50 text-amber-700 ring-amber-200", "bg-amber-500"],
  confirmed: ["bg-sky-50 text-sky-700 ring-sky-200", "bg-sky-500"],
  completed: ["bg-palm-50 text-palm-700 ring-palm-200", "bg-palm-500"],
  cancelled: ["bg-red-50 text-red-700 ring-red-200", "bg-red-500"],
};

/** Label status pesanan dalam bahasa Indonesia */
export function StatusBadge({ status, className = "" }: { status: BookingStatus; className?: string }) {
  const [badge, dot] = STYLES[status] ?? ["bg-gray-50 text-gray-700 ring-gray-200", "bg-gray-400"];
  return (
    <span className={`inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-xs font-semibold ring-1 ring-inset ${badge} ${className}`}>
      <span className={`h-1.5 w-1.5 rounded-full ${dot}`} />
      {STATUS_LABELS[status] ?? status}
    </span>
  );
}
