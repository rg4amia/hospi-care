import { cn } from '@/lib/utils';

export type StatusTone = 'success' | 'warning' | 'danger' | 'info' | 'neutral';

const toneClasses: Record<StatusTone, string> = {
    success:
        'bg-emerald-50 text-emerald-700 dark:bg-emerald-500/15 dark:text-emerald-300',
    warning:
        'bg-amber-50 text-amber-700 dark:bg-amber-500/15 dark:text-amber-300',
    danger: 'bg-rose-50 text-rose-700 dark:bg-rose-500/15 dark:text-rose-300',
    info: 'bg-sky-50 text-sky-700 dark:bg-sky-500/15 dark:text-sky-300',
    neutral: 'bg-muted text-muted-foreground',
};

/**
 * Guess a badge tone from a French status label.
 */
export function statusToneFor(label: string): StatusTone {
    if (/urgen|alerte|révoqu|annul|absent|risque élevé/i.test(label)) {
        return 'danger';
    }

    if (/attente|à |vérifier|partielle|pending|sortie/i.test(label)) {
        return 'warning';
    }

    if (/cours|appelé|planifi/i.test(label)) {
        return 'info';
    }

    if (/actif|active|confirm|valid|terminé|délivr|payée|envoyée|réalisée|hospitalisé|objectif/i.test(label)) {
        return 'success';
    }

    return 'neutral';
}

export function StatusBadge({
    label,
    tone,
    className,
}: {
    label: string;
    tone?: StatusTone;
    className?: string;
}) {
    return (
        <span
            className={cn(
                'inline-flex items-center rounded-md px-2 py-0.5 text-xs font-semibold whitespace-nowrap',
                toneClasses[tone ?? statusToneFor(label)],
                className,
            )}
        >
            {label}
        </span>
    );
}
