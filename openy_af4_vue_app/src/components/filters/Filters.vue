<template>
  <div class="filters-component">
    <div class="filters-header" :class="headerClasses">
      <span class="text-uppercase">
        <span class="title">{{ t('Filter') }}</span>
      </span>
      <a role="button" @click="clearFilters">{{ t('Clear Filters') }}</a>
    </div>
    <div class="filters">
      <template v-for="section in sections" :key="section.key">
        <Fieldset
          v-if="section.key === 'ages'"
          :label="section.label"
          :collapse-id="id + '-toggle-ages'"
          :collapsed="fieldsetCollapseState('schedule')"
          :counter="selectedAges.length"
          :hide-counter="true"
          :filters-on-top="filtersOnTop"
          :active-id="activeFieldset"
          @activate="activeFieldset = $event"
        >
          <AgesFilter
            :id="id + '-ages-filter'"
            v-model="selectedAges"
            :ages="ages"
            :max-ages="maxAges"
            :facets="data.facets.static_age_filter ? data.facets.static_age_filter : []"
            :headless="true"
          />
        </Fieldset>

        <Fieldset
          v-if="section.key === 'schedules'"
          :label="section.label"
          :collapse-id="id + '-toggle-schedules'"
          :collapsed="fieldsetCollapseState('schedule')"
          :counter="scheduleFiltersCount"
          :hide-counter="true"
          :filters-on-top="filtersOnTop"
          :active-id="activeFieldset"
          @activate="activeFieldset = $event"
        >
          <div class="schedules-filter-component">
            <AgesFilter
              v-if="!ageFilterSeparate"
              :id="id + '-ages-filter'"
              v-model="selectedAges"
              :ages="ages"
              :max-ages="maxAges"
              :facets="data.facets.static_age_filter ? data.facets.static_age_filter : []"
            />
            <DaysFilter
              v-if="legacyMode && !weeksFilter"
              :id="id + '-days-filter'"
              v-model="selectedDays"
              :days="days"
              :facets="data.facets.days_of_week"
            />
            <DaysTimesFilter
              v-if="!legacyMode && !weeksFilter"
              :id="id + '-days-times-filter'"
              v-model="selectedDaysTimes"
              :days-times="daysTimes"
              :facets="data.facets.af_weekdays_parts_of_day"
            />
            <WeeksFilter
              v-if="weeksFilter"
              :id="id + '-weeks-filter'"
              v-model="selectedWeeks"
              :weeks="weeks"
              :facets="data.facets.static_weeks_filter"
            />
          </div>
        </Fieldset>

        <Fieldset
          v-if="section.key === 'category_tags'"
          :label="section.label"
          :collapse-id="id + '-toggle-category-tags'"
          :collapsed="fieldsetCollapseState('category_tags')"
          :counter="categoryTagsFiltersCount"
          :hide-counter="true"
          :filters-on-top="filtersOnTop"
          :active-id="activeFieldset"
          @activate="activeFieldset = $event"
        >
          <CategoryTagsFilter
            :id="id + '-category-tags-filter'"
            v-model="selectedCategoryTags"
            :category-tags="categoryTags"
            :facets="data.facets.field_session_category_tags ? data.facets.field_session_category_tags : []"
            :limit-by-category-tag="limitByCategoryTag"
            :exclude-by-category-tag="excludeByCategoryTag"
            variant="list"
          />
        </Fieldset>

        <Fieldset
          v-if="section.key === 'activities'"
          :label="section.label"
          :collapse-id="id + '-toggle-activities'"
          :collapsed="fieldsetCollapseState('category')"
          :counter="activityFiltersCount"
          :hide-counter="true"
          :filters-on-top="filtersOnTop"
          :active-id="activeFieldset"
          @activate="activeFieldset = $event"
        >
          <ActivitiesFilter
            :id="id + '-activities-filter'"
            v-model="selectedActivities"
            :activities="activities"
            :facets="data.facets.field_activity_category"
            :multiple="!daxko"
            :limit-by-category="limitByCategory"
            :exclude-by-category="excludeByCategory"
            :flat="activitiesFlat"
          />
        </Fieldset>

        <Fieldset
          v-if="section.key === 'locations'"
          :label="section.label"
          :collapse-id="id + '-toggle-locations'"
          :collapsed="fieldsetCollapseState('locations')"
          :counter="locationFiltersCount"
          :hide-counter="true"
          :filters-on-top="filtersOnTop"
          :active-id="activeFieldset"
          @activate="activeFieldset = $event"
        >
          <LocationsFilter
            :id="id + '-locations-filter'"
            v-model="selectedLocations"
            :locations="locations"
            :facets="data.facets.locations"
            :limit-by-location="limitByLocation"
            :exclude-by-location="excludeByLocation"
          />
        </Fieldset>

        <Fieldset
          v-if="section.key === 'additional'"
          :label="section.label"
          :collapse-id="id + '-toggle-additional'"
          :collapsed="fieldsetCollapseState('additional')"
          :counter="additionalFiltersCount"
          :hide-counter="true"
          :filters-on-top="filtersOnTop"
          :active-id="activeFieldset"
          @activate="activeFieldset = $event"
        >
          <InMembershipsFilter
            v-if="inMembershipsFilter"
            :id="id + '-in-memberships-filter'"
            v-model="selectedInMemberships"
            :facets="data.facets.field_session_in_mbrsh"
          />
          <DurationsFilter
            v-if="durationFilter"
            :id="id + '-duration-filter'"
            v-model="selectedDurations"
            :durations="durations"
            :facets="data.facets.durations"
          />
          <StartMonthsFilter
            v-if="startMonthFilter"
            :id="id + '-start-months-filter'"
            v-model="selectedStartMonths"
            :start-months="startMonths"
            :facets="data.facets.start_months"
          />
        </Fieldset>
      </template>
    </div>
    <div class="filters-footer" :class="footerClasses">
      <div class="buttons">
        <div class="separator"></div>
        <button v-if="hasChanges" type="button" class="btn btn-lg btn-apply" @click="applyFilters">
          {{ t('Apply') }}
        </button>
        <button v-else type="button" class="btn btn-lg btn-clear" @click="clearFilters">
          {{ t('Clear filters') }}
        </button>
      </div>
    </div>
  </div>
</template>

<script>
import Fieldset from '@/components/Fieldset.vue'
import AgesFilter from '@/components/filters/Ages.vue'
import DaysFilter from '@/components/filters/Days.vue'
import DaysTimesFilter from '@/components/filters/DaysTimes.vue'
import WeeksFilter from '@/components/filters/Weeks.vue'
import LocationsFilter from '@/components/filters/Locations.vue'
import ActivitiesFilter from '@/components/filters/Activities.vue'
import InMembershipsFilter from '@/components/filters/InMemberships.vue'
import DurationsFilter from '@/components/filters/Durations.vue'
import StartMonthsFilter from '@/components/filters/StartMonths.vue'
import CategoryTagsFilter from '@/components/filters/CategoryTags.vue'

export default {
  name: 'Filters',
  components: {
    Fieldset,
    AgesFilter,
    DaysFilter,
    DaysTimesFilter,
    WeeksFilter,
    LocationsFilter,
    ActivitiesFilter,
    InMembershipsFilter,
    DurationsFilter,
    StartMonthsFilter,
    CategoryTagsFilter
  },
  props: {
    id: {
      type: String,
      default: 'mobile-filters'
    },
    data: {
      type: Object,
      required: true
    },
    ages: {
      type: Array,
      required: true
    },
    days: {
      type: Array,
      required: true
    },
    daysTimes: {
      type: Array,
      required: true
    },
    weeks: {
      type: Array,
      required: true
    },
    startMonths: {
      type: Array,
      required: true
    },
    durations: {
      type: Array,
      required: true
    },
    locations: {
      type: Array,
      required: true
    },
    activities: {
      type: Array,
      required: true
    },
    initialAges: {
      type: Array,
      required: true
    },
    initialDays: {
      type: Array,
      required: true
    },
    initialDaysTimes: {
      type: Array,
      required: true
    },
    initialWeeks: {
      type: Array,
      required: true
    },
    initialLocations: {
      type: Array,
      required: true
    },
    initialDurations: {
      type: Array,
      required: true
    },
    initialStartMonths: {
      type: Array,
      required: true
    },
    initialInMemberships: {
      type: Number,
      required: true,
      default: 0
    },
    initialActivities: {
      type: Array,
      required: true
    },
    maxAges: {
      type: Number,
      required: true
    },
    legacyMode: {
      type: Boolean,
      required: true
    },
    weeksFilter: {
      type: Boolean,
      required: true
    },
    startMonthFilter: {
      type: Boolean,
      required: true
    },
    durationFilter: {
      type: Boolean,
      required: true
    },
    inMembershipsFilter: {
      type: Boolean,
      required: true
    },
    filtersMode: {
      type: String,
      default: 'accumulative' // 'instant'
    },
    filtersSectionConfig: {
      type: Object,
      required: true
    },
    daxko: {
      type: Boolean,
      default: false
    },
    categoryTags: {
      type: Array,
      required: true
    },
    initialCategoryTags: {
      type: Array,
      required: true
    },
    limitByCategoryTag: {
      type: Array,
      required: true
    },
    excludeByCategoryTag: {
      type: Array,
      default: () => []
    },
    limitByCategory: {
      type: Array,
      required: true
    },
    excludeByCategory: {
      type: Array,
      required: true
    },
    limitByLocation: {
      type: Array,
      required: true
    },
    excludeByLocation: {
      type: Array,
      required: true
    },
    bsVersion: {
      type: Number,
      required: true
    },
    showCategoryTagsStep: {
      type: Boolean,
      default: true
    },
    showActivityStep: {
      type: Boolean,
      default: true
    },
    filtersOnTop: {
      type: Boolean,
      default: false
    },
    ageFilterSeparate: {
      type: Boolean,
      default: false
    },
    filtersAlphabetical: {
      type: Boolean,
      default: false
    },
    activitiesFlat: {
      type: Boolean,
      default: false
    }
  },
  data() {
    return {
      selectedAges: this.initialAges,
      selectedDays: this.initialDays,
      selectedDaysTimes: this.initialDaysTimes,
      selectedWeeks: this.initialWeeks,
      selectedLocations: this.initialLocations,
      selectedActivities: this.initialActivities,
      selectedInMemberships: this.initialInMemberships,
      selectedDurations: this.initialDurations,
      selectedStartMonths: this.initialStartMonths,
      selectedCategoryTags: this.initialCategoryTags,
      activeFieldset: ''
    }
  },
  computed: {
    sections() {
      const sections = [
        { key: 'ages', label: this.t('Age'), shown: this.ageFilterSeparate },
        { key: 'schedules', label: this.t('Schedules'), shown: true },
        { key: 'category_tags', label: this.t('Categories'), shown: this.categoryTags.length > 0 && this.showCategoryTagsStep },
        { key: 'activities', label: this.t('Activities'), shown: this.showActivityStep },
        { key: 'locations', label: this.t('Locations'), shown: true },
        { key: 'additional', label: this.t('Additional'), shown: this.inMembershipsFilter || this.durationFilter || this.startMonthFilter }
      ].filter(section => section.shown)
      return this.filtersAlphabetical ? sections.sort((a, b) => a.label.localeCompare(b.label)) : sections
    },
    scheduleFiltersCount() {
      return (
        (this.ageFilterSeparate ? 0 : this.selectedAges.length) +
        this.selectedDays.length +
        this.selectedDaysTimes.length +
        this.selectedWeeks.length
      )
    },
    categoryTagsFiltersCount() {
      return this.selectedCategoryTags.length
    },
    activityFiltersCount() {
      return this.selectedActivities.length
    },
    locationFiltersCount() {
      return this.selectedLocations.length
    },
    additionalFiltersCount() {
      let inMembershipQuantity = this.inMembershipsFilter ? +this.selectedInMemberships : 0
      let durationsQuantity = this.durationFilter ? this.selectedDurations.length : 0
      let startMonthQuantity = this.startMonthFilter ? this.selectedStartMonths.length : 0
      return inMembershipQuantity + durationsQuantity + startMonthQuantity
    },
    hasChanges() {
      if (this.filtersMode === 'instant') {
        return false
      }

      return (
        !this.isEqual(this.selectedAges, this.initialAges) ||
        !this.isEqual(this.selectedDays, this.initialDays) ||
        !this.isEqual(this.selectedDaysTimes, this.initialDaysTimes) ||
        !this.isEqual(this.selectedWeeks, this.initialWeeks) ||
        !this.isEqual(this.selectedLocations, this.initialLocations) ||
        !this.isEqual(this.selectedActivities, this.initialActivities) ||
        !this.isEqual(this.selectedInMemberships, this.initialInMemberships) ||
        !this.isEqual(this.selectedDurations, this.initialDurations) ||
        !this.isEqual(this.selectedStartMonths, this.initialStartMonths) ||
        !this.isEqual(this.selectedCategoryTags, this.initialCategoryTags)
      )
    },
    headerClasses() {
      return this.bsVersion === 4 ? 'd-none d-lg-flex' : 'hidden-xs hidden-sm'
    },
    footerClasses() {
      return this.bsVersion === 4 ? ['d-lg-none'] : ['hidden-md', 'hidden-lg']
    }
  },
  watch: {
    initialAges() {
      this.selectedAges = this.initialAges
    },
    initialDays() {
      this.selectedDays = this.initialDays
    },
    initialDaysTimes() {
      this.selectedDaysTimes = this.initialDaysTimes
    },
    initialWeeks() {
      this.selectedWeeks = this.initialWeeks
    },
    initialLocations() {
      this.selectedLocations = this.initialLocations
    },
    initialActivities() {
      this.selectedActivities = this.initialActivities
    },
    initialDurations() {
      this.selectedDurations = this.initialDurations
    },
    initialInMemberships() {
      this.selectedInMemberships = this.initialInMemberships
    },
    initialStartMonths() {
      this.selectedStartMonths = this.initialStartMonths
    },
    initialCategoryTags() {
      this.selectedCategoryTags = this.initialCategoryTags
    },
    selectedAges() {
      this.filterChange({ filter: 'selectedAges', value: this.selectedAges })
    },
    selectedDays() {
      this.filterChange({ filter: 'selectedDays', value: this.selectedDays })
    },
    selectedDaysTimes() {
      this.filterChange({ filter: 'selectedDaysTimes', value: this.selectedDaysTimes })
    },
    selectedWeeks() {
      this.filterChange({ filter: 'selectedWeeks', value: this.selectedWeeks })
    },
    selectedLocations() {
      this.filterChange({ filter: 'selectedLocations', value: this.selectedLocations })
    },
    selectedActivities() {
      this.filterChange({ filter: 'selectedActivities', value: this.selectedActivities })
    },
    selectedInMemberships() {
      this.filterChange({ filter: 'selectedInMemberships', value: this.selectedInMemberships })
    },
    selectedDurations() {
      this.filterChange({ filter: 'selectedDurations', value: this.selectedDurations })
    },
    selectedStartMonths() {
      this.filterChange({ filter: 'selectedStartMonths', value: this.selectedStartMonths })
    },
    selectedCategoryTags() {
      this.filterChange({ filter: 'selectedCategoryTags', value: this.selectedCategoryTags })
    }
  },
  methods: {
    clearFilters() {
      this.$emit('clearFilters')
    },
    filterChange(filter) {
      if (this.filtersMode === 'instant') {
        this.$emit('filterChange', filter)
      }
    },
    applyFilters() {
      for (let key of [
        'Ages',
        'Days',
        'DaysTimes',
        'Weeks',
        'Locations',
        'CategoryTags',
        'Activities',
        'InMemberships',
        'Durations',
        'StartMonths'
      ]) {
        if (!this.isEqual(this['selected' + key], this['initial' + key])) {
          this.$emit('filterChange', { filter: 'selected' + key, value: this['selected' + key] })
        }
      }
    },
    isEqual(array1, array2) {
      let length = array1.length === array2.length
      let includes =
        array1 instanceof Array && array2 instanceof Array
          ? array1.every(value => array2.includes(value))
          : array1 === array2
      return length && includes
    },
    fieldsetCollapseState(type) {
      return this.filtersSectionConfig[type]
    }
  }
}
</script>

<style lang="scss">
.filters-component {
  .filters-header {
    display: flex;
    justify-content: space-between;
    margin-bottom: 20px;

    .title {
      font-size: 14px;
      font-family: $af-font-body;
      font-weight: 400;
      line-height: 18px;
    }

    a {
      font-size: 18px;
      font-family: $af-font-body;
      line-height: 22px;
    }
  }

  .filters-footer {
    height: 140px;

    .buttons {

      .separator {
        height: 5px;
        background-color: $white;
        opacity: 0.1;
      }

      .btn {
        width: 100%;
        font-weight: bold;
        font-size: 18px;
        line-height: 46px;
        padding: 0;

        &.btn-clear {
          background-color: $white;
          color: $af-blue;
          border: 2px solid $af-blue;
        }

        &.btn-apply {
          background-color: $af-violet;
          color: $white;
          border: none;
          line-height: 50px;
        }
      }
    }
  }

  .fieldset-component {
    .fieldset-title {
      .title {
        font-family: $af-font-body;
        font-size: 15px;
        font-weight: 700;
        line-height: 18px;
        text-transform: uppercase;
      }
    }
  }
}
</style>
