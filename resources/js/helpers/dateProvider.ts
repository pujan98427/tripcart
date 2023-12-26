interface DateInterface {
    name: string;
    value: string;
}

const weeks: Array<DateInterface> = [
    {
        name: 'Sun',
        value: 'sun',
    },
    {
        name: 'Mon',
        value: 'mon',
    },
    {
        name: 'Tue',
        value: 'tue',
    },
    {
        name: 'Wed',
        value: 'wed',
    },
    {
        name: 'Thu',
        value: 'thu',
    },
    {
        name: 'Fri',
        value: 'fri',
    },
    {
        name: 'Sat',
        value: 'sat',
    },
];

const months: Array<DateInterface> = [
    {
        name: 'Jan',
        value: 'jan',
    },
    {
        name: 'Feb',
        value: 'feb',
    },
    {
        name: 'Mar',
        value: 'mar',
    },
    {
        name: 'Apr',
        value: 'apr',
    },
    {
        name: 'May',
        value: 'may',
    },
    {
        name: 'Jun',
        value: 'jun',
    },
    {
        name: 'Jul',
        value: 'jul',
    },
    {
        name: 'Aug',
        value: 'aug',
    },
    {
        name: 'Sep',
        value: 'sep',
    },
    {
        name: 'Oct',
        value: 'oct',
    },
    {
        name: 'Nov',
        value: 'nov',
    },
    {
        name: 'Dec',
        value: 'dec',
    },
];

export { weeks, months };
