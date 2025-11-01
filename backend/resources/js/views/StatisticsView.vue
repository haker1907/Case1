<template>
  <div class="statistics-view">
    <h2>Статистика</h2>
    
    <div class="controls">
      <div class="control-group">
        <label>Месяц:</label>
        <select v-model="selectedMonth" @change="loadMonthlyStats" class="control-input">
          <option v-for="month in months" :key="month.value" :value="month.value">
            {{ month.label }}
          </option>
        </select>
      </div>
      <div class="control-group">
        <label>Год:</label>
        <input
          v-model.number="selectedYear"
          type="number"
          min="2020"
          :max="currentYear"
          @change="loadMonthlyStats"
          class="control-input"
        />
      </div>
    </div>

    <div v-if="loading" class="loading">Загрузка...</div>
    <div v-else-if="error" class="error-message">{{ error }}</div>
    <div v-else-if="monthlyStats" class="stats-content">
      <div class="summary-cards">
        <div class="summary-card income">
          <h3>Доходы</h3>
          <p class="amount">{{ monthlyStats.summary.income }} UZS</p>
        </div>
        <div class="summary-card expense">
          <h3>Расходы</h3>
          <p class="amount">{{ monthlyStats.summary.expense }} UZS</p>
        </div>
        <div class="summary-card balance">
          <h3>Баланс</h3>
          <p class="amount">{{ monthlyStats.summary.balance }} UZS</p>
        </div>
      </div>

      <div class="stats-section">
        <h3>По категориям</h3>
        <table class="stats-table">
          <thead>
            <tr>
              <th>Категория</th>
              <th>Тип</th>
              <th>Сумма</th>
              <th>Количество</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="item in monthlyStats.by_category" :key="item.category_id">
              <td>{{ item.category_name }}</td>
              <td>
                <span :class="item.type === 'income' ? 'type-income' : 'type-expense'">
                  {{ item.type === 'income' ? 'Доход' : 'Расход' }}
                </span>
              </td>
              <td class="amount-cell">{{ formatNumber(item.total) }} UZS</td>
              <td>{{ item.count }}</td>
            </tr>
            <tr v-if="monthlyStats.by_category.length === 0">
              <td colspan="4" class="empty">Нет данных</td>
            </tr>
          </tbody>
        </table>
      </div>

      <div class="stats-section">
        <h3>По дням</h3>
        <table class="stats-table">
          <thead>
            <tr>
              <th>Дата</th>
              <th>Доходы</th>
              <th>Расходы</th>
              <th>Количество</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="item in monthlyStats.by_day" :key="item.date">
              <td>{{ item.date }}</td>
              <td class="amount-cell income">{{ formatNumber(item.income) }} UZS</td>
              <td class="amount-cell expense">{{ formatNumber(item.expense) }} UZS</td>
              <td>{{ item.count }}</td>
            </tr>
            <tr v-if="monthlyStats.by_day.length === 0">
              <td colspan="4" class="empty">Нет данных</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, onMounted, computed } from 'vue'
import api from '../services/api'
import { formatNumber } from '../utils/formatters'

interface MonthlyStats {
  month: string
  year: string
  summary: {
    income: string
    expense: string
    balance: string
  }
  by_category: Array<{
    category_id: number
    category_name: string
    type: 'income' | 'expense'
    total: number
    count: number
  }>
  by_day: Array<{
    date: string
    income: number
    expense: number
    count: number
  }>
}

const loading = ref(false)
const error = ref('')
const monthlyStats = ref<MonthlyStats | null>(null)

const currentYear = new Date().getFullYear()
const currentMonth = new Date().getMonth() + 1

const selectedYear = ref(currentYear)
const selectedMonth = ref(currentMonth)

const months = computed(() => {
  const monthNames = [
    'Январь', 'Февраль', 'Март', 'Апрель', 'Май', 'Июнь',
    'Июль', 'Август', 'Сентябрь', 'Октябрь', 'Ноябрь', 'Декабрь'
  ]
  
  return monthNames.map((name, index) => ({
    label: name,
    value: index + 1
  }))
})

onMounted(() => {
  loadMonthlyStats()
})

async function loadMonthlyStats() {
  loading.value = true
  error.value = ''

  try {
    const response = await api.get('/statistics/monthly', {
      params: {
        year: selectedYear.value,
        month: selectedMonth.value
      }
    })
    monthlyStats.value = response.data
  } catch (err: any) {
    error.value = 'Ошибка при загрузке статистики'
    console.error(err)
  } finally {
    loading.value = false
  }
}
</script>

<style scoped>
.statistics-view {
  display: flex;
  flex-direction: column;
  gap: 2rem;
}

h2 {
  margin: 0;
  color: #2c3e50;
}

.controls {
  display: flex;
  gap: 1rem;
  flex-wrap: wrap;
  padding: 1rem;
  background: white;
  border-radius: 8px;
  box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}

.control-group {
  display: flex;
  align-items: center;
  gap: 0.5rem;
}

label {
  font-weight: 500;
  color: #2c3e50;
}

.control-input {
  padding: 0.5rem;
  border: 1px solid #ddd;
  border-radius: 4px;
  font-size: 1rem;
}

.loading,
.error-message {
  text-align: center;
  padding: 2rem;
  color: #666;
}

.error-message {
  color: #e74c3c;
}

.stats-content {
  display: flex;
  flex-direction: column;
  gap: 2rem;
}

.summary-cards {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
  gap: 1.5rem;
}

.summary-card {
  background: white;
  padding: 1.5rem;
  border-radius: 8px;
  box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
  text-align: center;
}

.summary-card.income {
  border-top: 4px solid #27ae60;
}

.summary-card.expense {
  border-top: 4px solid #e74c3c;
}

.summary-card.balance {
  border-top: 4px solid #667eea;
}

.summary-card h3 {
  margin: 0 0 1rem 0;
  color: #666;
  font-size: 1rem;
  font-weight: 500;
}

.summary-card .amount {
  margin: 0;
  font-size: 2rem;
  font-weight: bold;
  color: #2c3e50;
}

.stats-section {
  background: white;
  padding: 1.5rem;
  border-radius: 8px;
  box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}

.stats-section h3 {
  margin: 0 0 1rem 0;
  color: #2c3e50;
}

.stats-table {
  width: 100%;
  border-collapse: collapse;
  margin-top: 1rem;
}

.stats-table thead {
  background-color: #f8f9fa;
}

.stats-table th,
.stats-table td {
  padding: 0.75rem;
  text-align: left;
  border-bottom: 1px solid #ddd;
  color: #2c3e50;
}

.stats-table th {
  font-weight: 600;
  color: #2c3e50;
}

.stats-table td {
  color: #2c3e50;
  font-weight: 400;
}

.type-income {
  color: #27ae60;
  font-weight: 600;
}

.type-expense {
  color: #e74c3c;
  font-weight: 600;
}

.amount-cell {
  text-align: right;
  font-weight: 600;
  font-variant-numeric: tabular-nums;
  color: #2c3e50;
}

.amount-cell.income {
  color: #27ae60;
  font-weight: 600;
}

.amount-cell.expense {
  color: #e74c3c;
  font-weight: 600;
}

.empty {
  text-align: center;
  color: #666;
  padding: 2rem;
}
</style>

