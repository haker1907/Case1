<template>
  <div class="transaction-table">
    <div class="table-header">
      <h3>История транзакций</h3>
      <div class="filters">
        <select v-model="filters.type" class="filter-input" @change="applyFilters">
          <option value="">Все типы</option>
          <option value="income">Доходы</option>
          <option value="expense">Расходы</option>
        </select>
        <input
          v-model="filters.startDate"
          type="date"
          class="filter-input"
          placeholder="Дата начала"
          @change="applyFilters"
        />
        <input
          v-model="filters.endDate"
          type="date"
          class="filter-input"
          placeholder="Дата конца"
          @change="applyFilters"
        />
        <button @click="resetFilters" class="reset-btn">Сбросить</button>
      </div>
    </div>
    <div v-if="loading" class="loading">Загрузка...</div>
    <div v-else-if="error" class="error-message">{{ error }}</div>
    <div v-else-if="transactions.length === 0" class="empty-message">
      Нет транзакций
    </div>
    <table v-else class="table">
      <thead>
        <tr>
          <th>Тип</th>
          <th>Категория</th>
          <th>Дата</th>
          <th>Сумма</th>
          <th>Итого</th>
          <th>Комментарий</th>
          <th>Действия</th>
        </tr>
      </thead>
      <tbody>
        <tr
          v-for="transaction in transactions"
          :key="transaction.id"
          :class="transaction.type === 'income' ? 'income-row' : 'expense-row'"
        >
          <td>
            <span :class="transaction.type === 'income' ? 'type-income' : 'type-expense'">
              {{ transaction.type === 'income' ? 'Доход' : 'Расход' }}
            </span>
          </td>
          <td>{{ transaction.category }}</td>
          <td>{{ transaction.date }}</td>
          <td class="amount-cell">{{ transaction.amount }} UZS</td>
          <td class="total-cell">{{ transaction.total }} UZS</td>
          <td>{{ transaction.comment || '-' }}</td>
          <td class="actions-cell">
            <button
              @click="handleEdit(transaction)"
              class="edit-btn"
              title="Редактировать"
            >
              Редактировать
            </button>
            <button
              @click="handleDelete(transaction.id)"
              class="delete-btn"
              title="Удалить"
            >
              Удалить
            </button>
          </td>
        </tr>
      </tbody>
    </table>
  </div>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue'
import api from '../services/api'

interface Transaction {
  id: number
  type: 'income' | 'expense'
  category: string
  date: string
  amount: string
  total: string
  comment?: string
  category_id: number
}

const emit = defineEmits<{
  edit: [transaction: Transaction]
}>()

const transactions = ref<Transaction[]>([])
const loading = ref(false)
const error = ref('')

const filters = ref({
  type: '',
  startDate: '',
  endDate: ''
})

onMounted(() => {
  loadTransactions()
})

async function loadTransactions() {
  loading.value = true
  error.value = ''

  try {
    const params: Record<string, string> = {}
    if (filters.value.type) {
      params.type = filters.value.type
    }
    if (filters.value.startDate) {
      params.start_date = filters.value.startDate
    }
    if (filters.value.endDate) {
      params.end_date = filters.value.endDate
    }

    const response = await api.get('/transactions', { params })
    transactions.value = response.data
  } catch (err: any) {
    error.value = 'Ошибка при загрузке транзакций'
    console.error(err)
  } finally {
    loading.value = false
  }
}

function applyFilters() {
  loadTransactions()
}

function resetFilters() {
  filters.value = {
    type: '',
    startDate: '',
    endDate: ''
  }
  loadTransactions()
}

function handleEdit(transaction: Transaction) {
  emit('edit', transaction)
}

async function handleDelete(id: number) {
  if (!confirm('Вы уверены, что хотите удалить эту транзакцию?')) {
    return
  }

  try {
    await api.delete(`/transactions/${id}`)
    await loadTransactions()
  } catch (err: any) {
    alert('Ошибка при удалении транзакции')
    console.error(err)
  }
}

defineExpose({
  loadTransactions
})
</script>

<style scoped>
.transaction-table {
  background: white;
  padding: 1.5rem;
  border-radius: 8px;
  box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}

.table-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 1.5rem;
  flex-wrap: wrap;
  gap: 1rem;
}

h3 {
  margin: 0;
  color: #2c3e50;
}

.filters {
  display: flex;
  gap: 0.5rem;
  flex-wrap: wrap;
}

.filter-input {
  padding: 0.5rem;
  border: 1px solid #ddd;
  border-radius: 4px;
  font-size: 0.9rem;
}

.reset-btn {
  padding: 0.5rem 1rem;
  background-color: #95a5a6;
  color: white;
  border: none;
  border-radius: 4px;
  cursor: pointer;
  font-size: 0.9rem;
}

.reset-btn:hover {
  background-color: #7f8c8d;
}

.loading,
.empty-message,
.error-message {
  text-align: center;
  padding: 2rem;
  color: #666;
}

.error-message {
  color: #e74c3c;
}

.table {
  width: 100%;
  border-collapse: collapse;
  margin-top: 1rem;
}

thead {
  background-color: #f8f9fa;
}

th,
td {
  padding: 0.75rem;
  text-align: left;
  border-bottom: 1px solid #ddd;
  color: #2c3e50;
}

th {
  font-weight: 600;
  color: #2c3e50;
}

td {
  color: #2c3e50;
  font-weight: 400;
}

.income-row {
  background-color: #f0f9f4;
}

.income-row td {
  color: #2c3e50;
}

.expense-row {
  background-color: #fef5f5;
}

.expense-row td {
  color: #2c3e50;
}

.type-income {
  color: #27ae60;
  font-weight: 600;
}

.type-expense {
  color: #e74c3c;
  font-weight: 600;
}

.amount-cell,
.total-cell {
  font-weight: 600;
  text-align: right;
  font-variant-numeric: tabular-nums;
  color: #2c3e50;
}

.actions-cell {
  display: flex;
  gap: 0.5rem;
}

.edit-btn,
.delete-btn {
  background: none;
  border: 1px solid #ddd;
  border-radius: 4px;
  cursor: pointer;
  font-size: 0.9rem;
  padding: 0.5rem 1rem;
  transition: all 0.2s;
  color: #666;
}

.edit-btn {
  color: #667eea;
  border-color: #667eea;
}

.edit-btn:hover {
  background: #667eea;
  color: white;
}

.delete-btn {
  color: #e74c3c;
  border-color: #e74c3c;
}

.delete-btn:hover {
  background: #e74c3c;
  color: white;
}

@media (max-width: 768px) {
  .table {
    font-size: 0.9rem;
  }
  
  th,
  td {
    padding: 0.5rem;
  }
}
</style>

