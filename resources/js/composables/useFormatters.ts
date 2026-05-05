export function formatDate(value: string | null | undefined): string {
    if (!value) return '';
    const d = new Date(value);
    if (Number.isNaN(d.getTime())) return value;
    return `${String(d.getDate()).padStart(2, '0')}.${String(d.getMonth() + 1).padStart(2, '0')}.${d.getFullYear()}`;
}

export function formatDateTime(value: string | null | undefined): string {
    if (!value) return '';
    const d = new Date(value);
    if (Number.isNaN(d.getTime())) return value;
    const date = formatDate(value);
    return `${date} ${String(d.getHours()).padStart(2, '0')}:${String(d.getMinutes()).padStart(2, '0')}`;
}

export function formatMoney(value: number | string | null | undefined): string {
    const n = typeof value === 'string' ? parseFloat(value) : value;
    if (n === null || n === undefined || Number.isNaN(n)) return '';
    return new Intl.NumberFormat('bs-BA', { minimumFractionDigits: 2, maximumFractionDigits: 2 }).format(n) + ' KM';
}

export function statusLabel(kod: string | undefined | null): string {
    switch (kod) {
        case 'otvoren':
            return 'Otvoren';
        case 'dopuna':
            return 'Dopuna';
        case 'odobren':
            return 'Odobren';
        case 'odbijen':
            return 'Odbijen';
        case 'pasivan':
            return 'Pasivan';
        default:
            return kod ?? '';
    }
}
