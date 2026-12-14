import { useMemo, useState } from 'react';
import { Search, X } from 'lucide-react';
import { Input } from '@/components/ui/input';
import { Button } from '@/components/ui/button';
import { cn } from '@/lib/utils';

export type GlobalSearchResult = {
    title: string;
    description?: string;
    href: string;
    category?: string;
};

export function GlobalSearch({
    placeholder = 'Rechercher patients, rendez-vous, consultations…',
    results,
    className,
}: {
    placeholder?: string;
    results: GlobalSearchResult[];
    className?: string;
}) {
    const [query, setQuery] = useState('');

    const filtered = useMemo(() => {
        const needle = query.trim().toLowerCase();
        if (!needle) return results;
        return results.filter((item) =>
            `${item.title} ${item.description ?? ''} ${item.category ?? ''}`.toLowerCase().includes(needle),
        );
    }, [query, results]);

    return (
        <div className={cn('rounded-2xl border bg-card p-4 shadow-sm shadow-primary/5', className)}>
            <div className="relative">
                <Search className="absolute top-1/2 left-3 size-4 -translate-y-1/2 text-muted-foreground" />
                <Input value={query} onChange={(e) => setQuery(e.target.value)} className="pl-9 pr-9" placeholder={placeholder} />
                {query && (
                    <Button type="button" variant="ghost" size="icon" className="absolute top-1/2 right-1 size-7 -translate-y-1/2" onClick={() => setQuery('')} aria-label="Effacer la recherche">
                        <X className="size-4" />
                    </Button>
                )}
            </div>
            <div className="mt-4 grid gap-2">
                {filtered.map((item) => (
                    <a key={`${item.category}-${item.title}-${item.href}`} href={item.href} className="rounded-xl border p-3 transition hover:bg-secondary/50">
                        <div className="flex items-center justify-between gap-3">
                            <div>
                                <p className="font-medium text-foreground">{item.title}</p>
                                {item.description && <p className="text-xs text-muted-foreground">{item.description}</p>}
                            </div>
                            {item.category && <span className="text-[10px] font-semibold uppercase tracking-wide text-muted-foreground">{item.category}</span>}
                        </div>
                    </a>
                ))}
                {filtered.length === 0 && <p className="py-6 text-center text-sm text-muted-foreground">Aucun résultat.</p>}
            </div>
        </div>
    );
}
