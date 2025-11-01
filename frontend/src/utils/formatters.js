/**
 * Форматирует число с пробелами как разделителем тысяч
 * @param {number|string} num - Число для форматирования
 * @param {number} decimals - Количество знаков после запятой (по умолчанию 2)
 * @returns {string} Отформатированная строка (например, "1 500 000.00")
 */
export function formatNumber(num, decimals = 2) {
  if (num === null || num === undefined || num === '') {
    return '0.00'
  }
  
  const number = typeof num === 'string' ? parseFloat(num) : num
  
  if (isNaN(number)) {
    return '0.00'
  }
  
  // Форматируем с пробелами как разделителем тысяч
  const parts = number.toFixed(decimals).split('.')
  parts[0] = parts[0].replace(/\B(?=(\d{3})+(?!\d))/g, ' ')
  
  return parts.join('.')
}

/**
 * Форматирует дату в формате DD.MM.YYYY
 * @param {string|Date} date - Дата для форматирования
 * @returns {string} Отформатированная дата (например, "10.03.2020")
 */
export function formatDate(date) {
  if (!date) return ''
  
  const d = new Date(date)
  if (isNaN(d.getTime())) return ''
  
  const day = String(d.getDate()).padStart(2, '0')
  const month = String(d.getMonth() + 1).padStart(2, '0')
  const year = d.getFullYear()
  
  return `${day}.${month}.${year}`
}

/**
 * Парсит дату из формата DD.MM.YYYY или ISO строки
 * @param {string} dateString - Строка с датой
 * @returns {Date|null} Объект Date или null
 */
export function parseDate(dateString) {
  if (!dateString) return null
  
  // Если уже ISO формат
  if (dateString.includes('T') || dateString.includes('-')) {
    return new Date(dateString)
  }
  
  // Если формат DD.MM.YYYY
  const parts = dateString.split('.')
  if (parts.length === 3) {
    const day = parseInt(parts[0], 10)
    const month = parseInt(parts[1], 10) - 1
    const year = parseInt(parts[2], 10)
    return new Date(year, month, day)
  }
  
  return new Date(dateString)
}

/**
 * Конвертирует дату в формат YYYY-MM-DD для input type="date"
 * @param {string|Date} date - Дата
 * @returns {string} Дата в формате YYYY-MM-DD
 */
export function dateToInputFormat(date) {
  if (!date) return ''
  
  const d = date instanceof Date ? date : parseDate(date)
  if (!d || isNaN(d.getTime())) return ''
  
  const year = d.getFullYear()
  const month = String(d.getMonth() + 1).padStart(2, '0')
  const day = String(d.getDate()).padStart(2, '0')
  
  return `${year}-${month}-${day}`
}

/**
 * Парсит число из строки с пробелами
 * @param {string} str - Строка с числом (например, "1 500 000.00")
 * @returns {number} Число
 */
export function parseNumber(str) {
  if (!str) return 0
  const cleaned = String(str).replace(/\s/g, '').replace(',', '.')
  return parseFloat(cleaned) || 0
}

/**
 * Форматирует дату в формате DD/MM/YYYY для отображения
 * @param {string|Date} date - Дата в формате YYYY-MM-DD или Date объект
 * @returns {string} Дата в формате DD/MM/YYYY
 */
export function formatDateDDMMYYYY(date) {
  if (!date) return ''
  
  let d
  if (date instanceof Date) {
    d = date
  } else if (typeof date === 'string') {
    // Если формат YYYY-MM-DD
    if (date.includes('-') && date.length === 10) {
      const parts = date.split('-')
      d = new Date(parseInt(parts[0], 10), parseInt(parts[1], 10) - 1, parseInt(parts[2], 10))
    } else if (date.includes('/')) {
      // Если уже DD/MM/YYYY
      const parts = date.split('/')
      if (parts.length === 3) {
        return date // Уже в правильном формате
      }
      d = new Date(date)
    } else {
      d = new Date(date)
    }
  } else {
    return ''
  }
  
  if (isNaN(d.getTime())) return ''
  
  const day = String(d.getDate()).padStart(2, '0')
  const month = String(d.getMonth() + 1).padStart(2, '0')
  const year = d.getFullYear()
  
  return `${day}/${month}/${year}`
}

/**
 * Конвертирует дату из формата DD/MM/YYYY в YYYY-MM-DD
 * @param {string} dateString - Дата в формате DD/MM/YYYY
 * @returns {string} Дата в формате YYYY-MM-DD или пустая строка
 */
export function dateDDMMYYYYToISO(dateString) {
  if (!dateString) return ''
  
  // Убираем пробелы
  const cleaned = dateString.trim()
  
  // Если формат DD/MM/YYYY
  if (cleaned.includes('/')) {
    const parts = cleaned.split('/')
    if (parts.length === 3) {
      const day = parts[0].padStart(2, '0')
      const month = parts[1].padStart(2, '0')
      const year = parts[2]
      
      // Валидация
      const dayNum = parseInt(day, 10)
      const monthNum = parseInt(month, 10)
      const yearNum = parseInt(year, 10)
      
      if (dayNum < 1 || dayNum > 31 || monthNum < 1 || monthNum > 12 || yearNum < 1900 || yearNum > 2100) {
        return ''
      }
      
      // Проверяем корректность даты
      const date = new Date(yearNum, monthNum - 1, dayNum)
      if (date.getDate() !== dayNum || date.getMonth() !== monthNum - 1 || date.getFullYear() !== yearNum) {
        return ''
      }
      
      return `${year}-${month}-${day}`
    }
  }
  
  // Если уже YYYY-MM-DD
  if (cleaned.includes('-') && cleaned.length === 10) {
    return cleaned
  }
  
  return ''
}

