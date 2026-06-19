<x-layout title="WELCOME">
    <form method="POST" action="/ideas">
        <div class="space-y-12">
            <div class="border-b border-white/10 pb-12">
                @csrf
                <div class="mt-10 grid grid-cols-1 gap-x-6 gap-y-8 sm:grid-cols-6">

                    <div class="col-span-full">
                        <label for="idea" class="block text-sm/6 font-medium text-white">Idea</label>
                        <div class="mt-2">
                            <textarea id="idea" name="description" rows="3" class="textarea  @error('description') textarea-error @enderror w-full"></textarea>
                        </div>
                    </div>

                </div>
                <x-form.error name="description" />
                
            </div>
        </div>
        </div>

        <div class="mt-6 flex items-center justify-end gap-x-6">
            <button type="submit" class="rounded-md bg-indigo-500 px-3 py-2 text-sm font-semibold text-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-500">Save</button>
        </div>
    </form>
</x-layout>