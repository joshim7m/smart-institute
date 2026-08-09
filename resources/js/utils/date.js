import moment from 'moment';

export const formatDate = (value, format = 'DD MMM, YYYY') => {
    if (!value) {
        return '—';
    }

    const date = moment(value);

    return date.isValid() ? date.format(format) : '—';
};
