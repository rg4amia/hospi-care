import { HeartPulse } from 'lucide-react';
import { cn } from '@/lib/utils';

export function BrandLogo({
    className,
    compact = false,
}: {
    className?: string;
    compact?: boolean;
}) {
    return (
        <div className={cn('flex items-center gap-3', className)}>
            <div className="flex size-10 shrink-0 items-center justify-center rounded-xl bg-primary text-primary-foreground shadow-md shadow-primary/25">
                <HeartPulse className="size-6" />
            </div>
            {!compact && (
                <div className="grid leading-tight">
                    <span className="text-lg font-bold tracking-tight text-foreground">
                        MediCore <span className="text-primary">AI</span>
                    </span>
                    <span className="text-xs font-medium text-primary/80">
                        Gestion clinique intelligente
                    </span>
                </div>
            )}
        </div>
    );
}
