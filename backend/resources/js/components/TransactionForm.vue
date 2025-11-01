<template>
  <div class="transaction-form">
    <div class="form-header">
      <h3>{{ editing ? 'Редактировать транзакцию' : 'Добавить транзакцию' }}</h3>
      <button
        v-if="!editing"
        type="button"
        @click="toggleFormCollapse"
        class="collapse-btn"
        :title="isCollapsed ? 'Развернуть форму' : 'Свернуть форму'"
      >
        {{ isCollapsed ? '▼' : '▲' }}
      </button>
    </div>
    
    <form v-show="!isCollapsed || editing" @submit.prevent="handleSubmit" class="form">
      <div class="form-row">
        <div class="form-group">
          <label for="date">Дата * (ДД/ММ/ГГГГ)</label>
          <input
            id="date"
            :value="displayDate"
            type="text"
            placeholder="ДД/ММ/ГГГГ"
            required
            class="form-input"
            maxlength="10"
            @input="handleDateInput"
            @blur="validateAndFormatDate"
          />
        </div>
        <div class="form-group type-group">
          <label>Тип *</label>
          <div class="type-buttons">
            <button
              type="button"
              @click="setTransactionType('income')"
              :class="['type-btn', 'income-btn', { active: formData.type === 'income' }]"
            >
              Доход
            </button>
            <button
              type="button"
              @click="setTransactionType('expense')"
              :class="['type-btn', 'expense-btn', { active: formData.type === 'expense' }]"
            >
              Расход
            </button>
          </div>
        </div>
      </div>
      <div class="form-group">
        <label for="category_id">Категория *</label>
        <div class="category-select-wrapper">
          <select
            id="category_id"
            v-model.number="formData.category_id"
            required
            class="form-input category-select"
            :disabled="filteredCategories.length === 0 && !showAddCategory"
          >
            <option :value="0">-- Выберите категорию --</option>
            <option
              v-for="cat in filteredCategories"
              :key="cat.id"
              :value="cat.id"
            >
              {{ cat.name }}
            </option>
          </select>
          <button
            type="button"
            @click="toggleAddCategory"
            class="add-category-btn"
            :title="showAddCategory ? 'Отменить добавление' : 'Добавить новую категорию'"
            :class="{ active: showAddCategory }"
          >
            {{ showAddCategory ? '✕' : '+' }}
          </button>
        </div>
        
        <!-- Форма добавления категории -->
        <transition name="slide-fade">
          <div v-if="showAddCategory" class="add-category-form-inline">
            <input
              v-model="newCategoryName"
              type="text"
              class="form-input"
              placeholder="Введите название категории"
              @keyup.enter="handleQuickAddCategory"
              @keyup.esc="toggleAddCategory"
              maxlength="255"
              ref="categoryNameInput"
            />
            <button
              type="button"
              @click="handleQuickAddCategory"
              class="quick-add-btn"
              :disabled="!newCategoryName.trim() || addingCategory"
            >
              {{ addingCategory ? 'Добавление...' : 'Добавить' }}
            </button>
          </div>
        </transition>
        
        <!-- Список всех категорий с возможностью удаления -->
        <div v-if="filteredCategories.length > 0 && !showAddCategory" class="user-categories-manager">
          <div class="user-categories-header">
            <span class="user-categories-title">Категории (можно удалить)</span>
            <button
              type="button"
              @click="showUserCategoriesList = !showUserCategoriesList"
              class="toggle-categories-btn"
              :title="showUserCategoriesList ? 'Скрыть список' : 'Показать список'"
            >
              {{ showUserCategoriesList ? '▲' : '▼' }}
            </button>
          </div>
          <transition name="slide-fade">
            <div v-if="showUserCategoriesList" class="user-categories-list">
              <div
                v-for="cat in filteredCategories"
                :key="cat.id"
                class="user-category-item"
                :class="{ 
                  'is-selected': formData.category_id === cat.id
                }"
              >
                <span 
                  class="category-name"
                  @click="formData.category_id = cat.id"
                  :title="formData.category_id === cat.id ? 'Текущая категория' : 'Выбрать категорию'"
                >
                  {{ cat.name }}
                </span>
                <button
                  type="button"
                  @click.stop="handleDeleteCategory(cat.id)"
                  class="delete-category-btn"
                  :disabled="deletingCategoryId === cat.id"
                  :title="deletingCategoryId === cat.id ? 'Удаление...' : 'Удалить категорию'"
                >
                  {{ deletingCategoryId === cat.id ? '...' : '✕' }}
                </button>
              </div>
            </div>
          </transition>
        </div>
        
        <div v-if="filteredCategories.length === 0 && !showAddCategory" class="category-hint warning">
          Нет доступных категорий для типа "{{ formData.type === 'income' ? 'Доход' : 'Расход' }}"
        </div>
        <div v-else-if="!showAddCategory && filteredCategories.length > 0" class="category-hint success">
          Доступно категорий: {{ filteredCategories.length }}
        </div>
      </div>
      <div class="form-row">
        <div class="form-group amount-group">
          <label for="amount">Сумма *</label>
          <div class="amount-input-wrapper">
            <input
              id="amount"
              v-model.number="formData.amount"
              type="number"
              step="0.01"
              min="0"
              required
              class="form-input amount-input"
              placeholder="0.00"
              @input="formatAmountDisplay"
            />
            <span class="amount-currency">UZS</span>
          </div>
          <div v-if="formData.amount > 0" class="amount-preview">
            {{ formatNumber(formData.amount) }} UZS
          </div>
        </div>
      </div>
      
      <div class="form-group">
        <label for="comment">Комментарий</label>
        <textarea
          id="comment"
          v-model="formData.comment"
          class="form-input"
          rows="3"
          maxlength="1000"
          placeholder="Добавьте комментарий (необязательно)"
        ></textarea>
        <div class="char-count">{{ (formData.comment || '').length }}/1000</div>
      </div>
      <transition name="slide-fade">
        <div v-if="error" class="error-message">
          {{ error }}
        </div>
      </transition>
      
      <transition name="slide-fade">
        <div v-if="successMessage" class="success-message">
          {{ successMessage }}
        </div>
      </transition>
      
      <div class="form-actions">
        <button
          v-if="editing"
          type="button"
          @click="handleCancel"
          class="cancel-btn"
        >
          Отмена
        </button>
        <button
          v-if="!editing && formData.amount > 0 && formData.category_id"
          type="button"
          @click="resetForm"
          class="clear-btn"
          title="Очистить форму"
        >
          Очистить
        </button>
        <button
          type="submit"
          class="submit-btn"
          :disabled="loading || !isFormValid"
          :class="{ 
            'income-submit': formData.type === 'income' && isFormValid,
            'expense-submit': formData.type === 'expense' && isFormValid
          }"
        >
          {{ loading ? 'Сохранение...' : (editing ? 'Сохранить' : 'Добавить транзакцию') }}
        </button>
      </div>
    </form>
    
    <!-- Быстрые действия (только для новой транзакции) -->
    <div v-if="!editing && isCollapsed" class="quick-actions">
      <button
        type="button"
        @click="isCollapsed = false"
        class="quick-action-btn"
      >
        Добавить транзакцию
      </button>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, computed, watch, onMounted, nextTick } from 'vue'
import api from '../services/api'
import { dateToInputFormat, formatNumber, formatDateDDMMYYYY, dateDDMMYYYYToISO } from '../utils/formatters'

interface Category {
  id: number
  name: string
  type: 'income' | 'expense'
  user_id?: number | null
}

interface Transaction {
  id?: number
  type: 'income' | 'expense'
  category_id: number
  amount: number
  date: string
  comment?: string
}

const props = defineProps<{
  transaction?: Transaction | null
  categories: Category[]
}>()

const emit = defineEmits<{
  submitted: []
  cancelled: []
  'category-added': []
}>()

// Загружаем сохраненный тип из localStorage
const savedType = localStorage.getItem('transaction_type') as 'income' | 'expense' | null
const defaultType = savedType && (savedType === 'income' || savedType === 'expense') ? savedType : 'income'

const formData = ref({
  date: dateToInputFormat(new Date()),
  type: defaultType,
  category_id: 0,
  amount: 0,
  comment: ''
})

const loading = ref(false)
const error = ref('')
const successMessage = ref('')
const showAddCategory = ref(false)
const newCategoryName = ref('')
const addingCategory = ref(false)
const isCollapsed = ref(false)
const categoryNameInput = ref<HTMLInputElement | null>(null)
const showUserCategoriesList = ref(false)
const deletingCategoryId = ref<number | null>(null)

const editing = computed(() => !!props.transaction)

// Computed property для отображения даты в формате DD/MM/YYYY
const displayDate = computed({
  get: () => {
    if (!formData.value.date) return ''
    return formatDateDDMMYYYY(formData.value.date)
  },
  set: (value: string) => {
    // Не устанавливаем напрямую, используем handleDateInput
  }
})

const isFormValid = computed(() => {
  return formData.value.category_id > 0 &&
         formData.value.amount > 0 &&
         formData.value.date &&
         filteredCategories.value.length > 0
})

const filteredCategories = computed(() => {
  if (!props.categories || props.categories.length === 0) {
    return []
  }
  
  const filtered = props.categories.filter(cat => cat.type === formData.value.type)
  
  // Сортируем по названию для удобства
  return filtered.sort((a, b) => a.name.localeCompare(b.name))
})

// Разделяем категории на системные и пользовательские
const defaultCategories = computed(() => {
  return filteredCategories.value.filter(cat => !cat.user_id || cat.user_id === null)
})

const userCategories = computed(() => {
  return filteredCategories.value.filter(cat => cat.user_id !== null && cat.user_id !== undefined)
})

watch(() => props.transaction, (newTransaction) => {
  if (newTransaction) {
    // Если транзакция приходит в формате DD/MM/YYYY или DD.MM.YYYY, конвертируем в YYYY-MM-DD
    let dateValue = newTransaction.date
    if (dateValue.includes('/')) {
      // Формат DD/MM/YYYY из API
      dateValue = dateDDMMYYYYToISO(dateValue) || dateToInputFormat(newTransaction.date)
    } else if (dateValue.includes('.')) {
      // Формат DD.MM.YYYY (старый формат для совместимости)
      const parts = dateValue.split('.')
      if (parts.length === 3) {
        dateValue = `${parts[2]}-${parts[1]}-${parts[0]}`
      }
    } else if (!dateValue.includes('-')) {
      dateValue = dateToInputFormat(newTransaction.date)
    }
    
    formData.value = {
      date: dateValue,
      type: newTransaction.type,
      category_id: newTransaction.category_id,
      amount: newTransaction.amount,
      comment: newTransaction.comment || ''
    }
  } else {
    resetForm()
  }
}, { immediate: true })

watch(() => formData.value.type, (newType, oldType) => {
  // Сохраняем выбранный тип в localStorage
  localStorage.setItem('transaction_type', newType)
  
  // Сбрасываем категорию при смене типа, если текущая категория не подходит
  const availableCats = filteredCategories.value
  const currentCategory = props.categories.find(c => c.id === formData.value.category_id)
  
  if (currentCategory && currentCategory.type !== newType) {
    formData.value.category_id = 0
  } else if (availableCats.length > 0 && !availableCats.find(c => c.id === formData.value.category_id)) {
    formData.value.category_id = 0
  }
}, { immediate: false })

function resetForm() {
  // Восстанавливаем сохраненный тип из localStorage
  const savedType = localStorage.getItem('transaction_type') as 'income' | 'expense' | null
  const defaultType = savedType && (savedType === 'income' || savedType === 'expense') ? savedType : 'income'
  
  formData.value = {
    date: dateToInputFormat(new Date()),
    type: defaultType,
    category_id: 0,
    amount: 0,
    comment: ''
  }
  error.value = ''
  successMessage.value = ''
  showAddCategory.value = false
  newCategoryName.value = ''
}

async function handleSubmit() {
  if (!formData.value.category_id || formData.value.category_id === 0) {
    error.value = 'Пожалуйста, выберите категорию'
    return
  }

  if (filteredCategories.value.length === 0) {
    error.value = 'Нет доступных категорий для выбранного типа'
    return
  }

  loading.value = true
  error.value = ''

  try {
    const data = {
      date: formData.value.date,
      type: formData.value.type,
      category_id: formData.value.category_id,
      amount: parseFloat(formData.value.amount.toString()),
      comment: formData.value.comment || null
    }

    if (editing.value && props.transaction?.id) {
      await api.put(`/transactions/${props.transaction.id}`, data)
    } else {
      await api.post('/transactions', data)
    }

    successMessage.value = editing.value ? 'Транзакция обновлена!' : 'Транзакция добавлена!'
    error.value = ''
    
    resetForm()
    
    // Скрываем сообщение об успехе через 3 секунды
    setTimeout(() => {
      successMessage.value = ''
    }, 3000)
    
    emit('submitted')
  } catch (err: any) {
    error.value = err?.response?.data?.message || 'Ошибка при сохранении транзакции'
    successMessage.value = ''
    if (err?.response?.data?.errors) {
      const errors = err.response.data.errors
      const firstError = Object.values(errors)[0] as string[]
      if (firstError && firstError.length > 0) {
        error.value = firstError[0]
      }
    }
  } finally {
    loading.value = false
  }
}

function handleCancel() {
  resetForm()
  emit('cancelled')
}

function toggleAddCategory() {
  showAddCategory.value = !showAddCategory.value
  if (showAddCategory.value) {
    newCategoryName.value = ''
    nextTick(() => {
      categoryNameInput.value?.focus()
    })
  }
}

function toggleFormCollapse() {
  isCollapsed.value = !isCollapsed.value
}

function setTransactionType(type: 'income' | 'expense') {
  formData.value.type = type
  // Сохраняем в localStorage сразу при изменении
  localStorage.setItem('transaction_type', type)
}

async function handleDeleteCategory(categoryId: number) {
  const category = props.categories.find(c => c.id === categoryId)
  if (!category) {
    return
  }

  if (!confirm(`Вы уверены, что хотите удалить категорию "${category.name}"?`)) {
    return
  }

  deletingCategoryId.value = categoryId
  error.value = ''
  successMessage.value = ''

  try {
    await api.delete(`/categories/${categoryId}`)
    
    // Если удаляемая категория была выбрана, сбрасываем выбор
    if (formData.value.category_id === categoryId) {
      formData.value.category_id = 0
    }
    
    // Показываем сообщение об успехе
    successMessage.value = 'Категория удалена!'
    setTimeout(() => {
      successMessage.value = ''
    }, 2000)
    
    // Уведомляем родительский компонент об обновлении категорий
    emit('category-added')
  } catch (err: any) {
    const errorMessage = err?.response?.data?.message || 'Ошибка при удалении категории'
    error.value = errorMessage
    
    // Если категория используется в транзакциях или защищена от удаления, показываем более понятное сообщение
    if (err?.response?.status === 422) {
      error.value = err?.response?.data?.message || 'Нельзя удалить категорию, которая используется в транзакциях или является системной'
    } else if (err?.response?.status === 403) {
      error.value = 'Недостаточно прав для удаления этой категории'
    }
  } finally {
    deletingCategoryId.value = null
  }
}

function formatAmountDisplay() {
  // Автоматическое форматирование при вводе
  if (formData.value.amount && formData.value.amount > 0) {
    // Округляем до 2 знаков после запятой
    formData.value.amount = Math.round(formData.value.amount * 100) / 100
  }
}

async function handleQuickAddCategory() {
  if (!newCategoryName.value.trim()) {
    return
  }

  addingCategory.value = true
  error.value = ''

  try {
    const response = await api.post('/categories', {
      name: newCategoryName.value.trim(),
      type: formData.value.type
    })

    // Добавляем новую категорию в список (если компонент не обновится автоматически)
    const newCategory = response.data
    
    // Выбираем только что созданную категорию
    formData.value.category_id = newCategory.id
    
    // Закрываем форму добавления
    showAddCategory.value = false
    newCategoryName.value = ''
    
    // Показываем сообщение об успехе
    successMessage.value = 'Категория добавлена!'
    setTimeout(() => {
      successMessage.value = ''
    }, 2000)
    
    // Уведомляем родительский компонент об обновлении категорий
    emit('category-added')
  } catch (err: any) {
    error.value = err?.response?.data?.message || 'Ошибка при добавлении категории'
    if (err?.response?.data?.errors) {
      const errors = err.response.data.errors
      const firstError = Object.values(errors)[0] as string[]
      if (firstError && firstError.length > 0) {
        error.value = firstError[0]
      }
    }
  } finally {
    addingCategory.value = false
  }
}

// Обработка ввода даты с маской DD/MM/YYYY
function handleDateInput(event: Event) {
  const target = event.target as HTMLInputElement
  let value = target.value.replace(/\D/g, '') // Убираем все нецифровые символы
  
  // Ограничиваем длину до 8 цифр (день + месяц + год)
  if (value.length > 8) {
    value = value.slice(0, 8)
  }
  
  // Форматируем: DD/MM/YYYY
  let formatted = value
  if (value.length > 2) {
    formatted = value.slice(0, 2) + '/' + value.slice(2)
  }
  if (value.length > 4) {
    formatted = value.slice(0, 2) + '/' + value.slice(2, 4) + '/' + value.slice(4)
  }
  
  target.value = formatted
  
  // Конвертируем в YYYY-MM-DD и сохраняем в formData
  const isoDate = dateDDMMYYYYToISO(formatted)
  if (isoDate) {
    formData.value.date = isoDate
    error.value = ''
  } else if (formatted.length === 10) {
    // Если формат правильный, но дата некорректная
    error.value = 'Неверная дата. Проверьте формат ДД/ММ/ГГГГ'
  }
}

// Валидация и форматирование даты при потере фокуса
function validateAndFormatDate(event: Event) {
  const target = event.target as HTMLInputElement
  const value = target.value.trim()
  
  if (!value) {
    formData.value.date = ''
    return
  }
  
  const isoDate = dateDDMMYYYYToISO(value)
  if (isoDate) {
    formData.value.date = isoDate
    // Обновляем отображение для корректного формата
    target.value = formatDateDDMMYYYY(isoDate)
    error.value = ''
  } else {
    error.value = 'Неверный формат даты. Используйте ДД/ММ/ГГГГ (например, 31/10/2025)'
    target.focus()
  }
}
</script>

<style scoped>
.transaction-form {
  background: white;
  padding: 1.5rem;
  border-radius: 12px;
  box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
  margin-bottom: 2rem;
  transition: all 0.3s ease;
}

.form-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 1.5rem;
  padding-bottom: 1rem;
  border-bottom: 2px solid #f0f0f0;
}

h3 {
  margin: 0;
  color: #2c3e50;
  font-size: 1.5rem;
  font-weight: 600;
}

.collapse-btn {
  background: transparent;
  border: none;
  font-size: 1.2rem;
  cursor: pointer;
  color: #666;
  padding: 0.5rem;
  transition: transform 0.2s;
}

.collapse-btn:hover {
  color: #2c3e50;
  transform: scale(1.1);
}

.form {
  display: flex;
  flex-direction: column;
}

.form-row {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 1rem;
  margin-bottom: 1rem;
}

@media (max-width: 768px) {
  .form-row {
    grid-template-columns: 1fr;
  }
}

.form-group {
  margin-bottom: 1rem;
}

.type-group {
  margin-bottom: 0;
}

label {
  display: block;
  margin-bottom: 0.5rem;
  color: #2c3e50;
  font-weight: 500;
}

.form-input {
  width: 100%;
  padding: 0.75rem;
  border: 1px solid #ddd;
  border-radius: 4px;
  font-size: 1rem;
  box-sizing: border-box;
  font-family: inherit;
}

.form-input select {
  padding-right: 2.5rem;
}

.form-input:focus {
  outline: none;
  border-color: #667eea;
}

.form-input:disabled {
  background-color: #f5f5f5;
  cursor: not-allowed;
}

.type-buttons {
  display: flex;
  gap: 0.5rem;
  margin-top: 0.5rem;
}

.type-btn {
  flex: 1;
  padding: 0.75rem 1rem;
  border: 2px solid #ddd;
  border-radius: 8px;
  font-size: 1rem;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.2s;
  background: white;
  color: #666;
}

.income-btn {
  border-color: #27ae60;
}

.income-btn:hover {
  border-color: #229954;
  background: #f0f9f4;
}

.income-btn.active {
  background: #27ae60;
  color: white;
  border-color: #27ae60;
  box-shadow: 0 2px 8px rgba(39, 174, 96, 0.3);
}

.expense-btn {
  border-color: #e74c3c;
}

.expense-btn:hover {
  border-color: #c0392b;
  background: #fef5f5;
}

.expense-btn.active {
  background: #e74c3c;
  color: white;
  border-color: #e74c3c;
  box-shadow: 0 2px 8px rgba(231, 76, 60, 0.3);
}

.category-select-wrapper {
  display: flex;
  gap: 0.5rem;
  align-items: stretch;
}

.category-select {
  flex: 1;
  padding-right: 2.75rem !important;
  appearance: none;
  -webkit-appearance: none;
  -moz-appearance: none;
  background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%23333' d='M6 9L1 4h10z'/%3E%3C/svg%3E");
  background-repeat: no-repeat;
  background-position: right 0.75rem center;
  background-size: 12px;
  cursor: pointer;
}

.add-category-btn {
  background-color: #27ae60;
  color: white;
  border: none;
  padding: 0.75rem 1rem;
  border-radius: 8px;
  font-size: 1.2rem;
  cursor: pointer;
  transition: all 0.2s;
  white-space: nowrap;
  font-weight: bold;
  min-width: 50px;
}

.add-category-btn:hover {
  background-color: #229954;
  transform: scale(1.05);
}

.add-category-btn.active {
  background-color: #e74c3c;
}

.add-category-btn.active:hover {
  background-color: #c0392b;
}

.add-category-form-inline {
  display: flex;
  gap: 0.5rem;
  margin-top: 0.75rem;
  padding: 1rem;
  background: #f8f9fa;
  border-radius: 8px;
  border: 2px dashed #27ae60;
  align-items: stretch;
  animation: slideDown 0.3s ease;
}

@keyframes slideDown {
  from {
    opacity: 0;
    transform: translateY(-10px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

.add-category-form-inline .form-input {
  flex: 1;
  border-color: #27ae60;
}

.quick-add-btn {
  background-color: #27ae60;
  color: white;
  border: none;
  padding: 0.75rem 1.5rem;
  border-radius: 8px;
  font-size: 1rem;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.2s;
  white-space: nowrap;
}

.quick-add-btn:hover:not(:disabled) {
  background-color: #229954;
  transform: scale(1.05);
}

.quick-add-btn:disabled {
  opacity: 0.6;
  cursor: not-allowed;
}

.category-hint {
  margin-top: 0.5rem;
  font-size: 0.85rem;
  padding: 0.5rem;
  border-radius: 4px;
}

.category-hint.success {
  color: #27ae60;
  background: #f0f9f4;
  border-left: 3px solid #27ae60;
}

.category-hint.warning {
  color: #f39c12;
  background: #fef9e7;
  border-left: 3px solid #f39c12;
}

.amount-input-wrapper {
  position: relative;
  display: flex;
  align-items: center;
}

.amount-input {
  padding-right: 2.5rem;
  font-size: 1.2rem;
  font-weight: 600;
}

.amount-currency {
  position: absolute;
  right: 1rem;
  color: #666;
  font-weight: 600;
  pointer-events: none;
}

.amount-preview {
  margin-top: 0.5rem;
  font-size: 1.1rem;
  font-weight: 600;
  color: #27ae60;
  text-align: right;
}

.char-count {
  margin-top: 0.25rem;
  font-size: 0.85rem;
  color: #999;
  text-align: right;
}

.error-message {
  color: #e74c3c;
  margin-bottom: 1rem;
  padding: 1rem;
  background: linear-gradient(135deg, #fee 0%, #fff5f5 100%);
  border-left: 4px solid #e74c3c;
  border-radius: 8px;
  font-size: 0.95rem;
  display: flex;
  align-items: center;
  gap: 0.5rem;
}

.error-icon {
  font-size: 1.2rem;
}

.success-message {
  color: #27ae60;
  margin-bottom: 1rem;
  padding: 1rem;
  background: linear-gradient(135deg, #f0f9f4 0%, #ffffff 100%);
  border-left: 4px solid #27ae60;
  border-radius: 8px;
  font-size: 0.95rem;
  display: flex;
  align-items: center;
  gap: 0.5rem;
}

.success-icon {
  font-size: 1.2rem;
  font-weight: bold;
}

.form-actions {
  display: flex;
  gap: 1rem;
  margin-top: 1rem;
}

.submit-btn {
  background-color: #667eea;
  color: white;
  border: none;
  padding: 0.875rem 2rem;
  border-radius: 8px;
  font-size: 1rem;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.2s;
  display: flex;
  align-items: center;
  gap: 0.5rem;
  flex: 1;
  justify-content: center;
  box-shadow: 0 2px 4px rgba(102, 126, 234, 0.3);
}

.submit-btn:hover:not(:disabled) {
  background-color: #5568d3;
  transform: translateY(-2px);
  box-shadow: 0 4px 8px rgba(102, 126, 234, 0.4);
}

.submit-btn.income-submit {
  background: linear-gradient(135deg, #27ae60 0%, #229954 100%);
  box-shadow: 0 2px 4px rgba(39, 174, 96, 0.3);
}

.submit-btn.income-submit:hover:not(:disabled) {
  background: linear-gradient(135deg, #229954 0%, #1e8449 100%);
  box-shadow: 0 4px 8px rgba(39, 174, 96, 0.4);
}

.submit-btn.expense-submit {
  background: linear-gradient(135deg, #e74c3c 0%, #c0392b 100%);
  box-shadow: 0 2px 4px rgba(231, 76, 60, 0.3);
}

.submit-btn.expense-submit:hover:not(:disabled) {
  background: linear-gradient(135deg, #c0392b 0%, #a93226 100%);
  box-shadow: 0 4px 8px rgba(231, 76, 60, 0.4);
}

.submit-btn:disabled {
  opacity: 0.6;
  cursor: not-allowed;
  transform: none;
}

.cancel-btn,
.clear-btn {
  background-color: #95a5a6;
  color: white;
  border: none;
  padding: 0.875rem 1.5rem;
  border-radius: 8px;
  font-size: 1rem;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.2s;
  display: flex;
  align-items: center;
  gap: 0.5rem;
}

.cancel-btn:hover,
.clear-btn:hover {
  background-color: #7f8c8d;
  transform: translateY(-2px);
}

.clear-btn {
  background-color: #e74c3c;
}

.clear-btn:hover {
  background-color: #c0392b;
}

.quick-actions {
  padding: 1rem;
  text-align: center;
}

.quick-action-btn {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  color: white;
  border: none;
  padding: 1rem 2rem;
  border-radius: 8px;
  font-size: 1rem;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.2s;
  width: 100%;
}

.quick-action-btn:hover {
  transform: translateY(-2px);
  box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
}

/* Анимации */
.slide-fade-enter-active,
.slide-fade-leave-active {
  transition: all 0.3s ease;
}

.slide-fade-enter-from,
.slide-fade-leave-to {
  opacity: 0;
  transform: translateY(-10px);
}

.user-categories-manager {
  margin-top: 0.75rem;
  padding: 0.75rem;
  background: #f8f9fa;
  border-radius: 8px;
  border: 1px solid #e0e0e0;
}

.user-categories-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 0.5rem;
}

.user-categories-title {
  font-size: 0.85rem;
  font-weight: 600;
  color: #666;
}

.toggle-categories-btn {
  background: transparent;
  border: none;
  cursor: pointer;
  font-size: 0.8rem;
  color: #666;
  padding: 0.25rem 0.5rem;
  transition: color 0.2s;
  border-radius: 4px;
}

.toggle-categories-btn:hover {
  color: #2c3e50;
  background: #e9ecef;
}

.user-categories-list {
  display: flex;
  flex-direction: column;
  gap: 0.5rem;
  margin-top: 0.5rem;
}

.user-category-item {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 0.5rem 0.75rem;
  background: white;
  border-radius: 6px;
  border: 1px solid #e0e0e0;
  transition: all 0.2s;
}

.user-category-item:hover {
  border-color: #667eea;
  background: #f8f9ff;
}

.user-category-item.is-selected {
  border-color: #667eea;
  background: #f0f4ff;
  box-shadow: 0 0 0 2px rgba(102, 126, 234, 0.1);
}

.category-name {
  flex: 1;
  font-size: 0.9rem;
  color: #2c3e50;
  cursor: pointer;
  user-select: none;
  transition: color 0.2s;
}

.category-name:hover {
  color: #667eea;
}

.user-category-item.is-selected .category-name {
  color: #667eea;
  font-weight: 600;
}

.delete-category-btn {
  background: #e74c3c;
  color: white;
  border: none;
  border-radius: 4px;
  padding: 0.25rem 0.5rem;
  font-size: 0.8rem;
  cursor: pointer;
  transition: all 0.2s;
  min-width: 28px;
  height: 28px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-weight: 600;
}

.delete-category-btn:hover:not(:disabled) {
  background: #c0392b;
  transform: scale(1.1);
}

.delete-category-btn:disabled {
  opacity: 0.6;
  cursor: not-allowed;
}
</style>

