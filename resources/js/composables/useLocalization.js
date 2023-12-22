import { useI18n } from 'vue-i18n';

/**
 *
 * @string locale
 * @object messages
 * @returns {Composer<NonNullable<{messages, locale: string}["messages"]>, NonNullable<{messages, locale: string}["datetimeFormats"]>, NonNullable<{messages, locale: string}["numberFormats"]>, string extends unknown ? string : string>}
 */
export default function (locale = 'en', messages) {
    const { t, locale: lang } = useI18n({
        locale,
        messages,
    });

    return { t, lang };
}
