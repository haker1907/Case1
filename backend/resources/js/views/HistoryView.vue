<template>
  <div class="history-view">
    <div v-if="categoriesLoading" class="loading">Загрузка категорий...</div>
    <div v-else-if="categoriesError" class="error">{{ categoriesError }}</div>
    <TransactionForm
      v-else
      :transaction="editingTransaction"
      :categories="categories"
      @submitted="handleFormSubmitted"
      @cancelled="handleFormCancelled"
      @category-added="handleCategoriesUpdated"
    />
    <TransactionTable
      ref="tableRef"
      :transaction="editingTransaction"
      @edit="handleEdit"
    />
  </div>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue'
import TransactionForm from '../components/TransactionForm.vue'
import TransactionTable from '../components/TransactionTable.vue'
import api from '../services/api'

interface Category {
  id: number
  name: string
  type: 'income' | 'expense'
}

interface Transaction {
  id: number
  type: 'income' | 'expense'
  category_id: number
  amount: number
  date: string
  comment?: string
}

const categories = ref<Category[]>([])
const categoriesLoading = ref(false)
const categoriesError = ref('')
const editingTransaction = ref<Transaction | null>(null)
const tableRef = ref<InstanceType<typeof TransactionTable> | null>(null)

onMounted(() => {
  loadCategories()
})

async function loadCategories() {
  categoriesLoading.value = true
  categoriesError.value = ''
  
  try {
    const response = await api.get('/categories')
    categories.value = response.data || []
    
    if (categories.value.length === 0) {
      categoriesError.value = 'Категории не найдены. Убедитесь, что миграции выполнены.'
    }
  } catch (err: any) {
    if (err.response?.status === 401) {
      categoriesError.value = 'Необходимо войти в систему'
    } else {
      categoriesError.value = 'Ошибка при загрузке категорий: ' + (err.response?.data?.message || err.message)
    }
  } finally {
    categoriesLoading.value = false
  }
}

function handleFormSubmitted() {
  editingTransaction.value = null
  if (tableRef.value) {
    tableRef.value.loadTransactions()
  }
}

function handleFormCancelled() {
  editingTransaction.value = null
}

function handleCategoriesUpdated() {
  loadCategories()
}

function handleEdit(transaction: any) {
  // Преобразуем данные транзакции для формы
  editingTransaction.value = {
    id: transaction.id,
    type: transaction.type,
    category_id: transaction.category_id,
    amount: parseFloat(transaction.amount.replace(/\s/g, '').replace(',', '.')),
    date: transaction.date.split('.').reverse().join('-'), // Конвертируем DD.MM.YYYY в YYYY-MM-DD
    comment: transaction.comment || ''
  }
  
  // Прокручиваем к форме
  window.scrollTo({ top: 0, behavior: 'smooth' })
}
</script>

<style scoped>
.history-view {
  display: flex;
  flex-direction: column;
}

.loading {
  text-align: center;
  padding: 2rem;
  color: #666;
}

.error {
  background-color: #fee;
  color: #e74c3c;
  padding: 1rem;
  border-radius: 4px;
  margin-bottom: 1rem;
  border: 1px solid #e74c3c;
}
</style>

