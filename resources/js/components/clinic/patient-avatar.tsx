import { useInitials } from '@/hooks/use-initials';
import { cn } from '@/lib/utils';

export function PatientAvatar({
    name,
    className,
}: {
    name?: string | null;
    className?: string;
    size?: 'sm' | 'md' | 'lg';
}) {
    const getInitials = useInitials();

    return (
        <span
            className={cn(
                'flex size-9 shrink-0 items-center justify-center rounded-full bg-secondary text-xs font-semibold text-secondary-foreground',
                className,
            )}
        >
            {getInitials(name)}
        </span>
    );
}
