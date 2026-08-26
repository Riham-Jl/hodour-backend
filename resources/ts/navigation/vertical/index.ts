export default [
  {
    title: 'Menu.Home',
    to: { name: 'root' },
    icon: { icon: 'tabler-smart-home' },
  },
  {
    title: 'Menu.Users',
    icon: { icon: 'tabler-users' },
    children: [
      { title: 'Menu.UsersList', to: 'users-list' },
    ],
  },  
  {
    title: 'Menu.Tafakkuds',
    icon: { icon: 'tabler-users' },
    children: [
      { title: 'Menu.TafakkudsList', to: 'tafakkuds-list' },
    ],
  },  
]
