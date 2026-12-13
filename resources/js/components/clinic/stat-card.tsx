import type { LucideIcon } from 'lucide-react';
import { ArrowUp } from 'lucide-react';
import type { ReactNode } from 'react';
import { cn } from '@/lib/utils';

export type StatTone = 'blue' | 'orange' | 'violet' | 'green' | 'red';

const toneClasses: Record<StatTone, string> = {
    blue: 'bg-sky-50 text-sky-600 dark:bg-sky-500/15 dark:text-sky-300',
    orange: 'bg-amber-50 text-amber-600 dark:bg-amber-500/15 dark:text-amber-300',
    violet: 'bg-violet-50 text-violet-600 dark:bg-violet-500/15 dark:text-violet-300',
    green: 'bg-emerald-50 text-emerald-600 dark:bg-emerald-500/15 dark:text-emerald-300',
    red: 'bg-rose-50 text-rose-600 dark:bg-rose-500/15 dark:text-rose-300',
};

export function StatCard({
    label,
    value,
    icon: Icon,
    tone = 'blue',
    trend,
    footer,
}: {
    label: string;
    value: string | number;
    icon: LucideIcon;
    tone?: StatTone;
    trend?: string;
    footer?: ReactNode;
}) {
    return (
        <div className="flex items-start gap-4 rounded-2xl border bg-card p-5 shadow-sm shadow-primary/5">
            <div
                className={cn(
                    'flex size-11 shrink-0 items-center justify-center rounded-full',
                    toneClasses[tone],
                )}
            >
                <Icon className="size-5" />
            </div>
            <div className="min-w-0">
                <p className="text-xs text-muted-foreground">{label}</p>
                <p className="mt-1 text-2xl font-bold tracking-tight text-foreground">
                    {value}
                </p>
                {trend && (
                    <p className="mt-1 flex items-center gap-1 text-xs text-muted-foreground">
                        <ArrowUp className="size-3 text-emerald-600" />
                        <span className="font-medium text-emerald-600">
                            {trend}
                        </span>
                        depuis hier
                    </p>
                )}
                {footer}
            </div>
        </div>
    );
}
