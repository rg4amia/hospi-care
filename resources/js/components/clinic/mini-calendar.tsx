import { ChevronLeft, ChevronRight } from 'lucide-react';
import { useMemo, useState } from 'react';
import { cn } from '@/lib/utils';

const weekDays = ['Dim', 'Lun', 'Mar', 'Mer', 'Jeu', 'Ven', 'Sam'];

export function MiniCalendar({ today = new Date() }: { today?: Date }) {
    const [visibleMonth, setVisibleMonth] = useState(
        () => new Date(today.getFullYear(), today.getMonth(), 1),
    );

    const days = useMemo(() => {
        const start = new Date(visibleMonth);
        start.setDate(1 - visibleMonth.getDay());

        return Array.from({ length: 42 }, (_, index) => {
            const day = new Date(start);
            day.setDate(start.getDate() + index);

            return day;
        });
    }, [visibleMonth]);

    const monthLabel = visibleMonth.toLocaleDateString('fr-FR', {
        month: 'long',
        year: 'numeric',
    });

    function shiftMonth(delta: number): void {
        setVisibleMonth(
            (current) =>
                new Date(current.getFullYear(), current.getMonth() + delta, 1),
        );
    }

    return (
        <div>
            <div className="flex items-center justify-between">
                <h2 className="text-base font-semibold capitalize text-foreground">
                    {monthLabel}
                </h2>
                <div className="flex items-center gap-1">
                    <button
                        type="button"
                        onClick={() => shiftMonth(-1)}
                        className="rounded-md p-1 text-muted-foreground hover:bg-accent"
                        aria-label="Mois précédent"
                    >
                        <ChevronLeft className="size-4" />
                    </button>
                    <button
                        type="button"
                        onClick={() => shiftMonth(1)}
                        className="rounded-md p-1 text-muted-foreground hover:bg-accent"
                        aria-label="Mois suivant"
                    >
                        <ChevronRight className="size-4" />
                    </button>
                </div>
            </div>
            <div className="mt-4 grid grid-cols-7 gap-y-1 text-center text-xs">
                {weekDays.map((day) => (
                    <span
                        key={day}
                        className="pb-2 text-[10px] font-semibold uppercase text-muted-foreground"
                    >
                        {day}
                    </span>
                ))}
                {days.map((day) => {
                    const isToday = day.toDateString() === today.toDateString();
                    const isOutside = day.getMonth() !== visibleMonth.getMonth();

                    return (
                        <span
                            key={day.toISOString()}
                            className={cn(
                                'mx-auto flex size-8 items-center justify-center rounded-full',
                                isOutside && 'text-muted-foreground/50',
                                isToday &&
                                    'bg-primary font-semibold text-primary-foreground',
                            )}
                        >
                            {day.getDate()}
                        </span>
                    );
                })}
            </div>
        </div>
    );
}
