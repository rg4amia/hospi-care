export type DonutSegment = {
    label: string;
    value: number;
    color: string;
};

/**
 * Lightweight SVG donut chart with a centred total.
 */
export function DonutChart({
    segments,
    centerLabel = 'Total',
    size = 160,
    thickness = 22,
}: {
    segments: DonutSegment[];
    centerLabel?: string;
    size?: number;
    thickness?: number;
}) {
    const total = segments.reduce((sum, segment) => sum + segment.value, 0);
    const radius = (size - thickness) / 2;
    const circumference = 2 * Math.PI * radius;
    let offset = 0;

    return (
        <div className="relative shrink-0" style={{ width: size, height: size }}>
            <svg
                viewBox={`0 0 ${size} ${size}`}
                className="-rotate-90"
                role="img"
                aria-label={`${centerLabel} : ${total}`}
            >
                <circle
                    cx={size / 2}
                    cy={size / 2}
                    r={radius}
                    fill="none"
                    strokeWidth={thickness}
                    className="stroke-muted"
                />
                {segments.map((segment) => {
                    const length = total ? (segment.value / total) * circumference : 0;
                    const dash = `${Math.max(length - 2, 0)} ${circumference}`;
                    const circle = (
                        <circle
                            key={segment.label}
                            cx={size / 2}
                            cy={size / 2}
                            r={radius}
                            fill="none"
                            stroke={segment.color}
                            strokeWidth={thickness}
                            strokeDasharray={dash}
                            strokeDashoffset={-offset}
                        />
                    );
                    offset += length;

                    return circle;
                })}
            </svg>
            <div className="absolute inset-0 flex flex-col items-center justify-center">
                <span className="text-xs text-muted-foreground">{centerLabel}</span>
                <span className="text-2xl font-bold text-foreground">{total}</span>
            </div>
        </div>
    );
}

export function DonutLegend({ segments }: { segments: DonutSegment[] }) {
    const total = segments.reduce((sum, segment) => sum + segment.value, 0);

    return (
        <ul className="grid gap-3 text-xs">
            {segments.map((segment) => (
                <li key={segment.label} className="flex items-center gap-3">
                    <span
                        className="size-2.5 rounded-sm"
                        style={{ backgroundColor: segment.color }}
                    />
                    <span className="flex-1 text-muted-foreground">{segment.label}</span>
                    <span className="font-medium text-foreground">
                        {segment.value}{' '}
                        <span className="text-muted-foreground">
                            ({total ? Math.round((segment.value / total) * 100) : 0} %)
                        </span>
                    </span>
                </li>
            ))}
        </ul>
    );
}
