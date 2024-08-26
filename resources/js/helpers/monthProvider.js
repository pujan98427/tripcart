/**
 * Date to manageable provider
 * @param date - use the format yyyy-MM-dd
 * @returns {string}
 */
export default function (date) {
    const [year, month, day] = date.split('-');
    let monthInWords = [
        '',
        'Jan',
        'Feb',
        'Mar',
        'Apr',
        'May',
        'Jun',
        'Jul',
        'Aug',
        'Sep',
        'Oct',
        'Nov',
        'Dec',
    ][Number(month)];

    return `${monthInWords} ${Number(day)}, ${year}`;
}
