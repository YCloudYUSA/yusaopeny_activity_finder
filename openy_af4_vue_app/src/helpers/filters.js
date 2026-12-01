export function activitiesList(src, activities) {
  const filters = []
  const activityDetails = value => {
    let result = ''
    activities.forEach(activity_type => {
      const activity = activity_type.value.find(item => String(item.value) === String(value))
      if (activity) {
        result = activity_type.label + ' (' + activity.label + ')'
      }
    })
    return result
  }

  src.forEach(item => filters.push(activityDetails(item)))
  return filters.filter(x => x !== '')
}

export function agesList(src, ages) {
  const filters = []
  const agesDetails = value => {
    let result = ''
    const age = ages.find(item => item.value === value)
    if (age) {
      result = age.label
    }
    return result
  }

  src.forEach(item => filters.push(agesDetails(item)))
  return filters.filter(x => x !== '')
}

export function daysList(src, days) {
  const filters = []
  const dayDetails = value => {
    let result = ''
    const day = days.find(item => item.value === value)
    if (day) {
      result = day.search_value.charAt(0).toUpperCase() + day.search_value.slice(1)
    }
    return result
  }

  src.forEach(day => filters.push(dayDetails(day)))
  return filters.filter(x => x !== '')
}

export function timesList(src, times) {
  const filters = []
  const timeDetails = value => {
    let result = ''
    const day = times.find(item => item.value === value)
    if (day) {
      result = day.label
    }
    return result
  }

  src.forEach(time => filters.push(timeDetails(time)))
  return filters.filter(x => x !== '')
}

export function daysTimesList(src, daysTimes) {
  const filters = []
  const daysTimesDetails = value => {
    let result = ''
    daysTimes.forEach(day => {
      const time = day.value.find(item => String(item.value) === String(value))
      if (time) {
        result =
          day.search_value.charAt(0).toUpperCase() +
          day.search_value.slice(1) +
          ' (' +
          time.label +
          ')'
      }
    })
    return result
  }

  src.forEach(item => filters.push(daysTimesDetails(item)))
  return filters.filter(x => x !== '')
}

export function locationsList(src, locations) {
  const filters = []
  const locationsDetails = value => {
    let result = ''
    locations.forEach(location_type => {
      const location = location_type.value.find(item => item.value === value)
      if (location) {
        result = location.label
      }
    })
    return result
  }

  src.forEach(item => filters.push(locationsDetails(item)))
  return filters.filter(x => x !== '')
}

export function weeksList(src, weeks) {
  const filters = []
  const weekDetails = value => {
    let result = ''
    const week = weeks.find(item => item.value === value)
    if (week) {
      result = week.label
    }
    return result
  }

  src.forEach(week => filters.push(weekDetails(week)))
  return filters.filter(x => x !== '')
}

export function durationsList(src, durations) {
  const filters = [];
  const durationDetails = value => {
    let result = '';

    const duration = durations.find(item => item.value === value);
    if (duration) {
      result = duration.label;
    }
    return result;
  };

  src.forEach(duration => filters.push(durationDetails(duration)));
  return filters.filter(x => x !== '');
}

export function startMonthsList(src, startMonths) {
  const filters = [];
  const startMonthsDetails = value => {
    let result = '';
    const startMonth = startMonths.find(item => item.value === value);
    if (startMonths) {
      result = startMonth.label;
    }
    return result;
  };

  src.forEach(startMonth => filters.push(startMonthsDetails(startMonth)));
  return filters.filter(x => x !== '');
}
