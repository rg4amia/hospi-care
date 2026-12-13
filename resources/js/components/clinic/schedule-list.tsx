import { StatusBadge } from '@/components/clinic/status-badge';
import { cn } from '@/lib/utils';

export type ScheduleEntry = {
    time: string;
    patient: string;
    reason: string;
    status: string;
};

export function ScheduleList({
    entries,
    className,
}: {
    entries: ScheduleEntry[];
    className?: string;
}) {
    return (
        <ul className={cn('grid gap-2', className)}>
            {entries.map((entry) => (
                <li
                    key={`${entry.time}-${entry.patient}`}
                    className="flex items-center gap-3 border-l-2 border-primary/30 py-1.5 pl-3"
                >
                    <span className="w-16 shrink-0 text-xs font-medium text-foreground">
                        {entry.time}
                    </span>
                    <div className="min-w-0 flex-1">
                        <p className="truncate text-xs font-semibold text-foreground">
                            {entry.patient}
                        </p>
                        <p className="truncate text-[11px] text-muted-foreground">
                            {entry.reason}
                        </p>
                    </div>
                    <StatusBadge label={entry.status} />
                </li>
            ))}
        </ul>
    );
}
