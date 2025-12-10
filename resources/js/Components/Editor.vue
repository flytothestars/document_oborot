<template>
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

const props = defineProps({
  content: String,
  variables: Object
})

/* ---------- 1. Создаем Node для переменных ---------- */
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

/* ---------- 2. Создаем редактор ---------- */
const editor = ref(
  new Editor({
    content: props.content || '<p>Начните писать...</p>',
    extensions: [StarterKit, Variable, TextAlign.configure({ types: ['paragraph', 'heading'] }), Placeholder.configure({ placeholder: 'Введите текст...' })],
  })
)

onBeforeUnmount(() => editor.value.destroy())

/* ---------- 3. Вставка переменной ---------- */
const addVariable = (name, value) => {
  editor.value.chain().focus().insertContent({
    type: 'variable',
    attrs: { name, value }
  }).run()
}

/* ---------- 4. Сохранение контента ---------- */
const saveContent = () => {
  const html = editor.value.getHTML()
  console.log(html)
  // Можно отправить axios.post('/documents', { content: html })
}
</script>

<style scoped>
</style>
