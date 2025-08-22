<?php
defined('BASEPATH') OR exit('No direct script access allowed');

if (!function_exists('document_link')) {
    function document_link($filename)
    {
        if (!empty($filename)) {
            $url = base_url('uploads/santri/' . $filename);
            return '<a href="' . $url . '" target="_blank" class="text-blue-600 hover:underline text-sm">Lihat Dokumen</a>';
        } else {
            return '<span class="text-sm text-gray-500">Belum diupload</span>';
        }
    }
}


if (!function_exists('document_upload')) {
    function document_upload($name, $current_file = null) {
        $html = '<div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-md relative">';
        
        if ($current_file) {
            $html .= '<div class="absolute top-2 right-2">
                <a href="'.base_url('uploads/santri/'.$current_file).'" target="_blank" class="text-primary hover:text-secondary">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    </svg>
                </a>
            </div>';
        }
        
        $html .= '<div class="space-y-1 text-center">
            <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48" aria-hidden="true">
                <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
            </svg>
            <div class="flex text-sm text-gray-600 justify-center">
                <label for="'.$name.'" class="relative cursor-pointer bg-white rounded-md font-medium text-primary hover:text-secondary focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-primary">
                    <span>Upload file</span>
                    <input id="'.$name.'" name="'.$name.'" type="file" class="sr-only">
                </label>
            </div>
            <p class="text-xs text-gray-500">PDF, JPG, PNG maksimal 2MB</p>';
        
        if ($current_file) {
            $html .= '<div class="flex items-center justify-center mt-2">
                <input id="hapus_'.$name.'" name="hapus_'.$name.'" type="checkbox" class="h-4 w-4 text-primary focus:ring-primary border-gray-300 rounded">
                <label for="hapus_'.$name.'" class="ml-2 block text-xs text-gray-700">Hapus dokumen saat disimpan</label>
            </div>';
        }
        
        $html .= '</div></div>';
        
        return $html;
    }
}
