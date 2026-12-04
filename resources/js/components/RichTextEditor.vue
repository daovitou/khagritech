<script setup lang="ts">
import { Ckeditor } from '@ckeditor/ckeditor5-vue';
import {
    Alignment,
    Autoformat,
    AutoImage,
    AutoLink,
    Base64UploadAdapter,
    BlockQuote,
    Bold,
    ClassicEditor,
    Code,
    CodeBlock,
    Essentials,
    FindAndReplace,
    FontBackgroundColor,
    FontColor,
    FontFamily,
    FontSize,
    Heading,
    Highlight,
    HorizontalLine,
    HtmlEmbed,
    Image,
    ImageCaption,
    ImageInsert,
    ImageResize,
    ImageStyle,
    ImageToolbar,
    ImageUpload,
    Indent,
    IndentBlock,
    Italic,
    Link,
    List,
    ListProperties,
    MediaEmbed,
    Paragraph,
    RemoveFormat,
    SelectAll,
    SourceEditing,
    SpecialCharacters,
    SpecialCharactersEssentials,
    Strikethrough,
    Subscript,
    Superscript,
    Table,
    TableCaption,
    TableCellProperties,
    TableProperties,
    TableToolbar,
    TodoList,
    Underline,
    Undo,
} from 'ckeditor5';
import 'ckeditor5/ckeditor5.css';
import { computed } from 'vue';

const props = withDefaults(
    defineProps<{
        modelValue: string;
        placeholder?: string;
        minHeight?: string;
    }>(),
    {
        placeholder: '',
        minHeight: '280px',
    },
);

const emit = defineEmits<{
    (e: 'update:modelValue', value: string): void;
}>();

const editor = ClassicEditor;

const editorConfig = computed(() => ({
    licenseKey: 'GPL',
    plugins: [
        Alignment,
        Autoformat,
        AutoImage,
        AutoLink,
        Base64UploadAdapter,
        BlockQuote,
        Bold,
        Code,
        CodeBlock,
        Essentials,
        FindAndReplace,
        FontBackgroundColor,
        FontColor,
        FontFamily,
        FontSize,
        Heading,
        Highlight,
        HorizontalLine,
        HtmlEmbed,
        Image,
        ImageCaption,
        ImageInsert,
        ImageResize,
        ImageStyle,
        ImageToolbar,
        ImageUpload,
        Indent,
        IndentBlock,
        Italic,
        Link,
        List,
        ListProperties,
        MediaEmbed,
        Paragraph,
        RemoveFormat,
        SelectAll,
        SourceEditing,
        SpecialCharacters,
        SpecialCharactersEssentials,
        Strikethrough,
        Subscript,
        Superscript,
        Table,
        TableCaption,
        TableCellProperties,
        TableProperties,
        TableToolbar,
        TodoList,
        Underline,
        Undo,
    ],
    toolbar: {
        items: [
            'undo',
            'redo',
            '|',
            'sourceEditing',
            'findAndReplace',
            'selectAll',
            '|',
            'heading',
            '|',
            'fontSize',
            'fontFamily',
            'fontColor',
            'fontBackgroundColor',
            'highlight',
            '|',
            'bold',
            'italic',
            'underline',
            'strikethrough',
            'subscript',
            'superscript',
            'code',
            'removeFormat',
            '|',
            'alignment',
            '|',
            'bulletedList',
            'numberedList',
            'todoList',
            'outdent',
            'indent',
            '|',
            'link',
            'insertImage',
            'mediaEmbed',
            'insertTable',
            'blockQuote',
            'codeBlock',
            'htmlEmbed',
            'horizontalLine',
            'specialCharacters',
        ],
        shouldNotGroupWhenFull: true,
    },
    heading: {
        options: [
            {
                model: 'paragraph' as const,
                title: 'Paragraph',
                class: 'ck-heading_paragraph',
            },
            {
                model: 'heading1' as const,
                view: 'h1',
                title: 'Heading 1',
                class: 'ck-heading_heading1',
            },
            {
                model: 'heading2' as const,
                view: 'h2',
                title: 'Heading 2',
                class: 'ck-heading_heading2',
            },
            {
                model: 'heading3' as const,
                view: 'h3',
                title: 'Heading 3',
                class: 'ck-heading_heading3',
            },
            {
                model: 'heading4' as const,
                view: 'h4',
                title: 'Heading 4',
                class: 'ck-heading_heading4',
            },
        ],
    },
    fontSize: {
        options: [10, 12, 14, 'default', 18, 20, 24, 28, 32],
        supportAllValues: true,
    },
    fontFamily: {
        options: [
            'default',
            'Kantumruy Pro, Noto Sans Khmer, sans-serif',
            'Plus Jakarta Sans, sans-serif',
            'Arial, Helvetica, sans-serif',
            'Georgia, serif',
            'Courier New, Courier, monospace',
        ],
        supportAllValues: true,
    },
    image: {
        toolbar: [
            'imageStyle:inline',
            'imageStyle:block',
            'imageStyle:side',
            '|',
            'toggleImageCaption',
            'imageTextAlternative',
        ],
    },
    table: {
        contentToolbar: [
            'tableColumn',
            'tableRow',
            'mergeTableCells',
            'tableProperties',
            'tableCellProperties',
        ],
    },
    list: {
        properties: {
            styles: true,
            startIndex: true,
            reversed: true,
        },
    },
    link: {
        addTargetToExternalLinks: true,
        defaultProtocol: 'https://',
    },
    placeholder: props.placeholder,
}));

const model = computed({
    get: () => props.modelValue ?? '',
    set: (val: string) => emit('update:modelValue', val),
});
</script>

<template>
    <div
        class="ck-editor-wrapper overflow-hidden rounded-xl border border-[#d6d0c4] dark:border-slate-700"
        :style="{ '--ck-min-height': minHeight }"
    >
        <Ckeditor v-model="model" :editor="editor" :config="editorConfig" />
    </div>
</template>
