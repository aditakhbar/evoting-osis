<x-filament-panels::page>

    @php $rekap = $this->getRekapData(); @endphp

    <x-filament::section :heading="'Rekap: ' . $rekap['judul']">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-gray-200 dark:border-gray-700 text-left text-gray-500 dark:text-gray-400">
                    <th class="pb-2 font-semibold">Kandidat</th>
                    <th class="pb-2 font-semibold text-center">Total Suara</th>
                    <th class="pb-2 font-semibold text-center">Persentase</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($rekap['kandidats'] as $k)
                <tr class="border-b border-gray-100 dark:border-gray-800">
                    <td class="py-2 font-medium text-gray-900 dark:text-white">{{ $k['nama'] }}</td>
                    <td class="py-2 text-center text-gray-700 dark:text-gray-300">{{ $k['suara'] }}</td>
                    <td class="py-2 text-center text-orange-500 font-semibold">{{ $k['persen'] }}%</td>
                </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <td class="pt-3 text-gray-500 dark:text-gray-400 text-xs" colspan="3">
                        Total suara masuk: <strong class="text-gray-900 dark:text-white">{{ $rekap['total'] }}</strong>
                    </td>
                </tr>
            </tfoot>
        </table>
    </x-filament::section>

    {{ $this->table }}

</x-filament-panels::page>