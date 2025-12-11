<!-- <template>
  <div class="border p-4 rounded bg-white">
    <div class="mb-2">
      <button 
        v-for="(value, name) in variables" 
        :key="name" 
        @click="addVariable(name, value)"
        class="bg-blue-500 text-white px-2 py-1 mr-2 rounded"
      >
        {{ name }}
      </button>
    </div>

    <editor-content :editor="editor" class="min-h-[200px] border p-2 rounded"/>
    
    <button @click="saveContent" class="mt-2 bg-green-500 text-white px-4 py-2 rounded">Сохранить</button>
  </div>
</template>

<script setup>
import { ref, onBeforeUnmount } from 'vue'
import { Editor, EditorContent, Node } from '@tiptap/vue-3'
import StarterKit from '@tiptap/starter-kit'
import Placeholder from '@tiptap/extension-placeholder'
import TextAlign from '@tiptap/extension-text-align'

// props: content + набор переменных
const props = defineProps({
  content: { type: String, default: '<p>Начните писать...</p>' },
  variables: { type: Object, default: () => ({}) },
})

/* ---------- Node для переменных ---------- */
const Variable = Node.create({
  name: 'variable',
  group: 'inline',
  inline: true,
  atom: true,
  addAttributes() {
    return {
      name: { default: '' },
      value: { default: '' }
    }
  },
  parseHTML() { return [{ tag: 'span[data-variable]' }] },
  renderHTML({ node, HTMLAttributes }) {
    return ['span', { ...HTMLAttributes, 'data-variable': node.attrs.name, class: 'bg-yellow-100 px-1 rounded' }, node.attrs.value]
  }
})

/* ---------- Создаем редактор ---------- */
const editor = ref(
  new Editor({
    content: props.content,
    extensions: [
      StarterKit,
      Variable,
      TextAlign.configure({ types: ['paragraph', 'heading'] }),
      Placeholder.configure({ placeholder: 'Введите текст...' }),
    ],
  })
)

onBeforeUnmount(() => editor.value.destroy())

/* ---------- Вставка переменной ---------- */
const addVariable = (name, value) => {
  editor.value.chain().focus().insertContent({
    type: 'variable',
    attrs: { name, value }
  }).run()
}

/* ---------- Сохранение ---------- */
const saveContent = () => {
  const html = editor.value.getHTML()
  console.log(html)
  // Здесь можно отправить axios.post('/documents', { content: html })
}
</script>

<style scoped></style> -->


<template>
  <div>
    <!-- Toolbar -->
    <div class="toolbar flex flex-wrap gap-2 mb-2">
      <button @click="toggleBold" :class="{ active: currentEditor.isActive('bold') }">B</button>
      <button @click="toggleItalic" :class="{ active: currentEditor.isActive('italic') }">I</button>
      <button @click="toggleUnderline" :class="{ active: currentEditor.isActive('underline') }">U</button>

      <button @click="setTextAlign('left')">Лево</button>
      <button @click="setTextAlign('center')">Центр</button>
      <button @click="setTextAlign('right')">Право</button>

      <label>
        Цвет текста:
        <input type="color" @change="setColor($event.target.value)" />
      </label>
      <label>
        Размер шрифта:
        <input type="number" min="8" max="72" @change="setFontSize($event.target.value)" />
      </label>

      <!-- Вставка картинки -->
      <input type="file" @change="onImageSelected" accept="image/*" />

      <!-- Переменные -->
      <div class="ml-4 flex gap-1">
        <button v-for="(value, name) in variables" :key="name" @click="addVariable(name, value)">
          {{ name }}
        </button>
      </div>
    </div>

    <!-- Страницы -->
    <div v-for="(page, index) in pages" :key="index" class="page">
      <editor-content :editor="page.editor" class="editor-content"/>
      <div class="page-number">{{ index + 1 }}</div>
    </div>

    <!-- Кнопки -->
    <div class="mt-4 flex gap-2">
      <button @click="addPage" class="px-4 py-2 bg-blue-500 text-white rounded">Добавить страницу</button>
      <button @click="saveDocument" class="px-4 py-2 bg-green-500 text-white rounded">Сохранить документ</button>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onBeforeUnmount } from 'vue'
import { Editor, EditorContent, Node } from '@tiptap/vue-3'
import StarterKit from '@tiptap/starter-kit'
import TextAlign from '@tiptap/extension-text-align'
import Placeholder from '@tiptap/extension-placeholder'
import Image from '@tiptap/extension-image'
import { TextStyle } from '@tiptap/extension-text-style'
import { mergeAttributes } from '@tiptap/core'

// props
const props = defineProps({
  content: { type: String, default: '<p>Начало документа</p>' },
  variables: { type: Object, default: () => ({}) }
})

// Node для переменных
const Variable = Node.create({
  name: 'variable',
  group: 'inline',
  inline: true,
  atom: true,
  addAttributes() {
    return { name: { default: '' }, value: { default: '' } }
  },
  parseHTML() { return [{ tag: 'span[data-variable]' }] },
  renderHTML({ node, HTMLAttributes }) {
    return ['span', mergeAttributes(HTMLAttributes, { class: 'bg-yellow-200 px-1 rounded', 'data-variable': node.attrs.name }), node.attrs.value]
  }
})

// TextStyle с поддержкой блоков
const StyledText = TextStyle.extend({
  addOptions() {
    return {
      ...this.parent?.(),
      types: ['textStyle', 'paragraph', 'heading'], // применяем к блокам
    }
  }
})

// Страницы
const pages = ref([
  { editor: new Editor({
      extensions: [
        StarterKit,
        Variable,
        TextAlign.configure({ types: ['paragraph','heading'] }),
        Placeholder.configure({ placeholder: 'Введите текст...' }),
        Image,
        StyledText,
      ],
      content: props.content
  }) }
])

// текущий редактор (последняя страница)
const currentEditor = computed(() => pages.value[pages.value.length - 1].editor)

// кнопки форматирования
const toggleBold = () => currentEditor.value.chain().focus().toggleBold().run()
const toggleItalic = () => currentEditor.value.chain().focus().toggleItalic().run()
const toggleUnderline = () => currentEditor.value.chain().focus().toggleUnderline().run()
const setTextAlign = (align) => currentEditor.value.chain().focus().setTextAlign(align).run()
const setColor = (color) => currentEditor.value.chain().focus().setMark('textStyle', { color }).run()
const setFontSize = (size) => currentEditor.value.chain().focus().setMark('textStyle', { fontSize: `${size}px` }).run()

// вставка переменной
const addVariable = (name, value) => {
  currentEditor.value.chain().focus().insertContent({ type: 'variable', attrs: { name, value } }).run()
}

// вставка картинки
const onImageSelected = (event) => {
  const file = event.target.files[0]
  if (!file) return
  const reader = new FileReader()
  reader.onload = (e) => {
    const src = e.target.result
    currentEditor.value.chain().focus().setImage({ src }).run()
  }
  reader.readAsDataURL(file)
}

// добавление страницы
const addPage = () => {
  pages.value.push({
    editor: new Editor({
      extensions: [
        StarterKit,
        Variable,
        TextAlign.configure({ types: ['paragraph','heading'] }),
        Placeholder.configure({ placeholder: 'Новая страница...' }),
        Image,
        StyledText,
      ],
      content: ''
    })
  })
}

// сохранение документа
const saveDocument = () => {
  const htmlPages = pages.value.map(p => p.editor.getHTML())
  console.log(htmlPages.join('<div style="page-break-after: always;"></div>'))
}

// уничтожение
onBeforeUnmount(() => pages.value.forEach(p => p.editor.destroy()))
</script>

<style scoped>
.page {
  width: 21cm;
  height: 29.7cm;
  padding: 2cm;
  margin: 1cm auto;
  box-shadow: 0 0 5px rgba(0,0,0,0.2);
  background: white;
  overflow: hidden;
  position: relative;
  margin-bottom: 1.5cm;
}
.page-number {
  position: absolute;
  bottom: 1cm;
  right: 2cm;
  font-size: 12px;
  color: #666;
}
.editor-content {
  min-height: 25cm;
  max-height: 25cm;
  overflow-y: auto; /* прокрутка вместо обрезки */
}
.toolbar button {
  padding: 0.3rem 0.5rem;
  border: 1px solid #ccc;
  border-radius: 3px;
  cursor: pointer;
}
.toolbar button.active { background: #ddd; }
</style>
