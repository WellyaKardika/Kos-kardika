@extends('layouts.app')

@section('title', 'Kost Baruna Jimbaran - Beranda')

@section('content')
<div class="container mx-auto px-4 py-8 md:py-12">
    <!-- Hero Section -->
    <section id="hero" class="relative bg-gradient-to-r from-primary to-gray-900 rounded-xl shadow-1xl overflow-hidden mb-12 md:mb-16">
        <div class="absolute inset-0 bg-cover bg-center opacity-30" style="background-image: url('{{ asset('img/banner-kos.jpg') }}');"></div>
        
        <div class="relative z-10 py-16 md:py-24 text-center">
            <h2 class="text-4xl md:text-6xl font-extrabold text-custom-text leading-tight mb-4 animate-fade-in-down">
                Temukan Kamar Kos Ideal Anda
            </h2>
            <p class="text-lg md:text-xl text-gray-300 max-w-3xl mx-auto mb-8 animate-fade-in-up">
                Kost Baruna Jimbaran menawarkan kenyamanan dan fasilitas lengkap di lokasi strategis.
            </p>
            <a href="#room-list" class="inline-block bg-secondary text-primary font-bold py-3 px-8 rounded-full text-lg shadow-lg hover:bg-orange-600 transition duration-300 transform hover:scale-105 animate-zoom-in">
                Lihat Pilihan Kamar
            </a>
        </div>
    </section>

    <!-- Room List Section -->
    <section id="room-list" class="mb-12">
        <h3 class="text-3xl md:text-4xl font-bold text-custom-text text-center mb-8 md:mb-12">
            Pilihan Tipe Kamar
        </h3>

        <div id="room-cards-container" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- Room cards will be dynamically inserted here by JavaScript -->
            @forelse($roomsData as $room)
                <div class="bg-gray-800 rounded-xl shadow-xl overflow-hidden transform transition duration-300 hover:scale-[1.02] hover:shadow-2xl flex flex-col">
                    <img src="{{ $room['image'] }}" alt="{{ $room['type'] }}" class="w-full h-48 object-cover">
                    <div class="p-6 flex-grow flex flex-col">
                        <h4 class="text-2xl font-bold text-secondary mb-2">{{ $room['type'] }}</h4>
                        <p class="text-gray-300 mb-2">Ketersediaan: <span class="font-semibold {{ $room['availability'] > 0 ? 'text-green-400' : 'text-red-400'}}">{{ $room['availability'] > 0 ? $room['availability'] . ' unit' : 'Terisi Penuh' }}</span></p>
                        <p class="text-xl font-bold text-custom-text mb-4">{{ $room['price'] }}</p>
                        <p class="text-gray-400 text-sm mb-4 flex-grow">{{ $room['shortDescription'] }}</p>
                        <button data-room-id="{{ $room['id'] }}" class="view-detail-btn mt-auto bg-secondary text-primary font-semibold py-2 px-4 rounded-lg shadow-md hover:bg-orange-600 transition duration-300">
                            Lihat Detail
                        </button>
                    </div>
                </div>
            @empty
                <p class="text-gray-400 col-span-full text-center text-lg">Tidak ada kamar tersedia saat ini.</p>
            @endforelse
        </div>
    </section>
</div>

<!-- Room Detail Modal -->
<div id="roomDetailModal" class="fixed inset-0 z-50 hidden flex items-center justify-center p-4 modal-backdrop">
    <div class="bg-primary rounded-xl shadow-2xl p-6 md:p-8 max-w-4xl w-full max-h-[90vh] overflow-y-auto transform scale-95 opacity-0 transition-all duration-300 ease-out">
        <div class="flex justify-between items-center mb-6 border-b border-gray-700 pb-4">
            <h4 id="modalRoomType" class="text-3xl font-bold text-secondary">Tipe Kamar</h4>
            <button id="closeModalBtn" class="text-gray-400 hover:text-custom-text transition duration-300">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 md:gap-8">
            <div class="relative rounded-lg overflow-hidden shadow-xl">
                <img id="modalRoomImage" src="https://placehold.co/600x400/031927/fdfdfd?text=Gambar+Kamar" alt="Gambar Kamar" class="w-full h-auto object-cover">
                <div id="modalRoomAvailability" class="absolute top-4 left-4 bg-secondary text-primary text-sm md:text-base font-semibold px-3 py-1 rounded-full shadow-md">Tersedia</div>
            </div>
            <div>
                <p id="modalRoomPrice" class="text-2xl md:text-3xl font-bold text-custom-text mb-4">Rp 1.000.000/bulan</p>
                <div class="mb-4">
                    <h5 class="text-xl font-semibold text-gray-300 mb-2">Deskripsi Kamar:</h5>
                    <p id="modalRoomDescription" class="text-gray-400 leading-relaxed text-sm md:text-base"></p>
                </div>
                <div class="mb-4">
                    <h5 class="text-xl font-semibold text-gray-300 mb-2">Ukuran:</h5>
                    <p id="modalRoomSize" class="text-gray-400 text-sm md:text-base"></p>
                </div>
                <div class="mb-6">
                    <h5 class="text-xl font-semibold text-gray-300 mb-2">Fasilitas:</h5>
                    <ul id="modalRoomFacilities" class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-gray-400 text-sm md:text-base">
                        <!-- Facilities will be inserted here -->
                    </ul>
                </div>

                <a id="whatsappBtn" href="https://wa.me/6282236999070?text=Halo,%20saya%20tertarik%20dengan%20kamar%20tipe%20[TIPE_KAMAR]%20di%20Kost%20Baruna%20Jimbaran.%20Apakah%20masih%20tersedia?" target="_blank" class="w-full inline-block bg-secondary text-primary font-bold py-3 px-6 rounded-full text-lg text-center shadow-lg hover:bg-orange-600 transition duration-300 transform hover:scale-105">
                    <svg class="inline-block w-6 h-6 mr-2 -mt-1" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.52 3.4 1.49 4.85l-1.53 5.58 5.72-1.5c1.38.77 2.94 1.18 4.54 1.18 5.46 0 9.91-4.45 9.91-9.91s-4.45-9.91-9.91-9.91zm.04 1.54c4.63 0 8.38 3.75 8.38 8.38s-3.75 8.38-8.38 8.38c-1.52 0-2.95-.4-4.2-1.16l-3.93 1.03 1.06-3.88c-.85-1.28-1.3-2.77-1.3-4.37 0-4.63 3.75-8.38 8.38-8.38zm5.55 12.39l-.4-.2c-.22-.1-.58-.29-.81-.39-.2-.1-.4-.1-.58.15s-.75.89-.92 1.07c-.16.19-.33.21-.61.08-.28-.13-1.18-.43-2.25-1.39-.83-.75-1.39-1.66-1.56-1.92-.16-.21-.01-.32.12-.45.11-.11.25-.29.37-.45.16-.2.22-.32.3-.5.08-.18.04-.32-.02-.45-.06-.11-.58-1.4-.8-1.9c-.2-.5-.4-.41-.58-.42-.16-.01-.35-.01-.5-.01-.16 0-.41.06-.63.29-.21.2-.81.79-.81 1.93s.83 2.23.95 2.4c.12.16 1.63 2.49 3.93 3.49.83.35 1.48.56 1.98.71.55.17 1.05.14 1.44.09.43-.05 1.28-.52 1.46-1.02.18-.5.18-.92.12-1.02z"/></svg>
                    Hubungi via WhatsApp
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const roomsData = @json($roomsData ?? []);

    const roomCardsContainer = document.getElementById('room-cards-container');
    const roomDetailModal = document.getElementById('roomDetailModal');
    const closeModalBtn = document.getElementById('closeModalBtn');
    const modalRoomType = document.getElementById('modalRoomType');
    const modalRoomAvailability = document.getElementById('modalRoomAvailability');
    const modalRoomPrice = document.getElementById('modalRoomPrice');
    const modalRoomDescription = document.getElementById('modalRoomDescription');
    const modalRoomSize = document.getElementById('modalRoomSize');
    const modalRoomFacilities = document.getElementById('modalRoomFacilities');
    const modalRoomImage = document.getElementById('modalRoomImage');
    const whatsappBtn = document.getElementById('whatsappBtn');

    roomCardsContainer.addEventListener('click', (event) => {
        if (event.target.classList.contains('view-detail-btn')) {
            const roomId = event.target.dataset.roomId;
            const selectedRoom = roomsData.find(room => room.id === roomId);
            
            if (selectedRoom) {
                modalRoomType.textContent = selectedRoom.type;
                modalRoomAvailability.textContent = selectedRoom.availability > 0 ? 'Tersedia: ' + selectedRoom.availability + ' unit' : 'Terisi Penuh';
                modalRoomAvailability.className = `absolute top-4 left-4 text-sm md:text-base font-semibold px-3 py-1 rounded-full shadow-md ${selectedRoom.availability > 0 ? 'bg-green-500 text-white' : 'bg-red-500 text-white'}`;
                modalRoomPrice.textContent = selectedRoom.price;
                modalRoomDescription.textContent = selectedRoom.longDescription;
                modalRoomSize.textContent = selectedRoom.size;
                modalRoomImage.src = selectedRoom.image;
                modalRoomImage.alt = selectedRoom.type;

                modalRoomFacilities.innerHTML = '';
                if (selectedRoom.facilities && selectedRoom.facilities.length > 0) {
                    selectedRoom.facilities.forEach(facility => {
                        const li = document.createElement('li');
                        li.textContent = '• ' + facility;
                        modalRoomFacilities.appendChild(li);
                    });
                } else {
                    const li = document.createElement('li');
                    li.textContent = 'Tidak ada fasilitas tambahan yang dicatat.';
                    modalRoomFacilities.appendChild(li);
                }

                const whatsappMessage = `Halo, saya tertarik dengan kamar tipe ${selectedRoom.type} di Kost Baruna Jimbaran. Apakah masih tersedia?`;
                whatsappBtn.href = `https://wa.me/6282236999070?text=${encodeURIComponent(whatsappMessage)}`;

                roomDetailModal.classList.remove('hidden');
                setTimeout(() => {
                    roomDetailModal.querySelector('div').classList.remove('scale-95', 'opacity-0');
                    roomDetailModal.querySelector('div').classList.add('scale-100', 'opacity-100');
                }, 50);
            }
        }
    });

    closeModalBtn.addEventListener('click', () => {
        roomDetailModal.querySelector('div').classList.remove('scale-100', 'opacity-100');
        roomDetailModal.querySelector('div').classList.add('scale-95', 'opacity-0');
        setTimeout(() => {
            roomDetailModal.classList.add('hidden');
        }, 300);
    });

    roomDetailModal.addEventListener('click', (event) => {
        if (event.target === roomDetailModal) {
            roomDetailModal.querySelector('div').classList.remove('scale-100', 'opacity-100');
            roomDetailModal.querySelector('div').classList.add('scale-95', 'opacity-0');
            setTimeout(() => {
                roomDetailModal.classList.add('hidden');
            }, 300);
        }
    });
</script>
@endpush
