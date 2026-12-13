import { Search } from 'lucide-react';
import { useMemo, useState } from 'react';
import { StatusBadge } from '@/components/clinic/status-badge';
import { Input } from '@/components/ui/input';

const allStatuses = 'Tous les statuts';

/**
 * Searchable table whose last column is rendered as a status badge.
 */
export function DataTable({
    columns,
    rows,
    emptyMessage = 'Aucun résultat.',
}: {
    columns: string[];
    rows: string[][];
    emptyMessage?: string;
}) {
    const [query, setQuery] = useState('');
    const [status, setStatus] = useState(allStatuses);

    const statuses = useMemo(
        () => [...new Set(rows.map((row) => row[row.length - 1]))],
        [rows],
    );

    const filteredRows = useMemo(() => {
        const needle = query.trim().toLowerCase();

        return rows.filter(
            (row) =>
                (status === allStatuses || row[row.length - 1] === status) &&
                (needle === '' || row.join(' ').toLowerCase().includes(needle)),
        );
    }, [rows, query, status]);

    return (
        <div className="rounded-2xl border bg-card shadow-sm shadow-primary/5">
            <div className="flex flex-col gap-3 border-b p-4 sm:flex-row sm:items-center sm:justify-between">
                <div className="relative w-full sm:max-w-xs">
                    <Search className="absolute top-1/2 left-3 size-4 -translate-y-1/2 text-muted-foreground" />
                    <Input
                        value={query}
                        onChange={(event) => setQuery(event.target.value)}
                        placeholder="Rechercher…"
                        className="pl-9"
                    />
                </div>
                <select
                    value={status}
                    onChange={(event) => setStatus(event.target.value)}
                    className="h-9 rounded-md border border-input bg-transparent px-3 text-sm"
                    aria-label="Filtrer par statut"
                >
                    <option>{allStatuses}</option>
                    {statuses.map((value) => (
                        <option key={value}>{value}</option>
                    ))}
                </select>
            </div>
            <div className="overflow-x-auto">
                <table className="w-full text-sm">
                    <thead>
                        <tr className="bg-muted/60">
                            {columns.map((column) => (
                                <th
                                    key={column}
                                    className="px-4 py-3 text-left text-[11px] font-semibold tracking-wide text-muted-foreground uppercase"
                                >
                                    {column}
                                </th>
                            ))}
                        </tr>
                    </thead>
                    <tbody>
                        {filteredRows.map((row) => (
                            <tr
                                key={row.join('|')}
                                className="border-t hover:bg-muted/40"
                            >
                                {row.map((cell, index) => (
                                    <td
                                        key={`${columns[index]}-${cell}`}
                                        className="px-4 py-3 whitespace-nowrap text-foreground/80"
                                    >
                                        {index === row.length - 1 ? (
                                            <StatusBadge label={cell} />
                                        ) : index === 0 ? (
                                            <span className="font-semibold text-foreground">
                                                {cell}
                                            </span>
                                        ) : (
                                            cell
                                        )}
                                    </td>
                                ))}
                            </tr>
                        ))}
                        {filteredRows.length === 0 && (
                            <tr>
                                <td
                                    colSpan={columns.length}
                                    className="px-4 py-10 text-center text-muted-foreground"
                                >
                                    {emptyMessage}
                                </td>
                            </tr>
                        )}
                    </tbody>
                </table>
            </div>
            <div className="border-t px-4 py-3 text-xs text-muted-foreground">
                {filteredRows.length} enregistrement(s) sur {rows.length}
            </div>
        </div>
    );
}
