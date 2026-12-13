import { Link } from '@inertiajs/react';
import type { InertiaLinkProps } from '@inertiajs/react';
import type { ReactNode } from 'react';
import { cn } from '@/lib/utils';

export function Panel({
    title,
    description,
    actionLabel = 'Voir tout',
    actionHref,
    action,
    className,
    contentClassName,
    children,
}: {
    title: string;
    description?: string;
    actionLabel?: string;
    actionHref?: NonNullable<InertiaLinkProps['href']>;
    action?: ReactNode;
    className?: string;
    contentClassName?: string;
    children: ReactNode;
}) {
    return (
        <section
            className={cn(
                'flex flex-col rounded-2xl border bg-card text-card-foreground shadow-sm shadow-primary/5',
                className,
            )}
        >
            <header className="flex items-start justify-between gap-3 px-5 pt-5">
                <div>
                    <h2 className="text-sm font-semibold text-foreground">
                        {title}
                    </h2>
                    {description && (
                        <p className="mt-0.5 text-xs text-muted-foreground">
                            {description}
                        </p>
                    )}
                </div>
                {action ??
                    (actionHref && (
                        <Link
                            href={actionHref}
                            className="text-xs font-medium text-primary hover:underline"
                        >
                            {actionLabel}
                        </Link>
                    ))}
            </header>
            <div className={cn('flex-1 p-5', contentClassName)}>{children}</div>
        </section>
    );
}
